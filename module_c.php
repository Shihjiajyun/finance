<?php
// ── 模組C：庫存與訂購預測引擎 ──

// C-1 EOQ 計算
$eoq_result = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['calc_eoq'])) {
    $D = (float)($_POST['annual_demand'] ?? 0);  // 年需求量
    $S = (float)($_POST['order_cost']    ?? 0);  // 每次下單成本
    $H = (float)($_POST['holding_cost']  ?? 0);  // 單位年持有成本
    $current_batch = (float)($_POST['current_batch'] ?? 0);

    if ($H > 0 && $D > 0 && $S > 0) {
        $eoq = sqrt((2 * $D * $S) / $H);

        // 年總成本比較
        $eoq_order_cost   = ($D / $eoq)          * $S;
        $eoq_holding_cost = ($eoq / 2)            * $H;
        $eoq_total_cost   = $eoq_order_cost + $eoq_holding_cost;

        $cur_order_cost   = ($current_batch > 0) ? ($D / $current_batch) * $S : 0;
        $cur_holding_cost = ($current_batch > 0) ? ($current_batch / 2)  * $H : 0;
        $cur_total_cost   = $cur_order_cost + $cur_holding_cost;

        $saving = $cur_total_cost - $eoq_total_cost;

        $eoq_result = compact(
            'D','S','H','eoq','current_batch',
            'eoq_order_cost','eoq_holding_cost','eoq_total_cost',
            'cur_order_cost','cur_holding_cost','cur_total_cost','saving'
        );
    }
}

// C-2 安全庫存
$ss_result = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['calc_ss'])) {
    $daily_sales  = (float)($_POST['daily_sales']  ?? 0);
    $safety_days  = (int)  ($_POST['safety_days']  ?? 14);
    $lead_days    = (int)  ($_POST['lead_days']     ?? 7);
    $unit_price   = (float)($_POST['unit_price']   ?? 0);

    $safety_stock      = $daily_sales * $safety_days;
    $reorder_point     = $daily_sales * ($lead_days + $safety_days);
    $safety_stock_cost = $safety_stock * $unit_price;

    $ss_result = compact('daily_sales','safety_days','lead_days','unit_price',
                         'safety_stock','reorder_point','safety_stock_cost');
}

// C-3 庫存健康
$inv_result = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['calc_inv'])) {
    $cogs          = (float)($_POST['cogs']        ?? 0) * 10000;
    $avg_inv       = (float)($_POST['avg_inv']     ?? 0) * 10000;
    $stale_pct     = (float)($_POST['stale_pct']   ?? 0);
    $expire_pct    = (float)($_POST['expire_pct']  ?? 0);
    $total_rev     = (float)($_POST['total_rev']   ?? 0) * 10000;

    $turnover      = ($avg_inv > 0) ? $cogs / $avg_inv : 0;
    $inv_days      = ($turnover > 0) ? 365 / $turnover : 0;
    $inv_ratio     = ($total_rev > 0) ? $avg_inv / $total_rev * 100 : 0;

    $health_score  = 100;
    if ($inv_days > 180) $health_score -= 40;
    elseif ($inv_days > 120) $health_score -= 20;
    elseif ($inv_days > 90) $health_score -= 10;
    $health_score -= $stale_pct * 0.8;
    $health_score -= $expire_pct * 1.5;
    $health_score = max(0, min(100, $health_score));

    $health_status = $health_score >= 75 ? 'green' : ($health_score >= 50 ? 'yellow' : 'red');
    $health_label  = $health_score >= 75 ? '健康' : ($health_score >= 50 ? '需注意' : '⚠ 警示');

    $inv_result = compact('cogs','avg_inv','stale_pct','expire_pct','total_rev',
                          'turnover','inv_days','inv_ratio','health_score','health_status','health_label');
}
?>
<!DOCTYPE html>
<html lang="zh-TW">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>模組C：庫存預測引擎 - 滴雞精財務系統</title>
    <link rel="stylesheet" href="style.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4/dist/chart.umd.min.js"></script>
</head>
<body>
<div class="wrapper">
    <?php include 'sidebar.php'; ?>

    <div class="main-content">
        <div class="topbar">
            <div class="topbar-title">
                <h2>📦 模組C：庫存與訂購預測引擎</h2>
                <div class="breadcrumb">滴雞精財務系統 / 模組C / EOQ + 安全庫存 + 庫存健康</div>
            </div>
        </div>

        <div class="content">

            <!-- C-1 EOQ 計算器 -->
            <div class="section-title">⚙️ C-1 經濟訂購量模型（EOQ）</div>

            <div class="formula-box">
                <div class="f-title">EOQ 公式</div>
                <span class="hl">EOQ</span> = √（<span class="val">2 × D × S</span> ÷ <span class="val">H</span>）<br>
                D = 年需求量 ｜ S = 每次下單成本 ｜ H = 單位年持有成本<br>
                <span class="hl">目標：</span>找出「年訂購成本 + 年持有成本」總和最小的批次量
            </div>

            <div class="grid grid-2">
                <!-- EOQ 輸入 -->
                <div class="card">
                    <div class="card-header">
                        <div class="card-title">輸入生產/採購參數</div>
                        <div class="card-subtitle">計算最佳經濟訂購批次量</div>
                    </div>
                    <form method="post">
                        <input type="hidden" name="calc_eoq" value="1">
                        <div class="form-grid">
                            <div class="form-group">
                                <label class="form-label">年需求量 D（盒）</label>
                                <input type="number" name="annual_demand" class="form-input"
                                    value="<?= htmlspecialchars($_POST['annual_demand'] ?? '15000') ?>" step="1" min="0">
                                <div class="form-hint">文件示範：15,000 盒/年</div>
                            </div>
                            <div class="form-group">
                                <label class="form-label">每次生產開機成本 S（元）</label>
                                <input type="number" name="order_cost" class="form-input"
                                    value="<?= htmlspecialchars($_POST['order_cost'] ?? '80000') ?>" step="100" min="0">
                                <div class="form-hint">文件示範：80,000 元/次</div>
                            </div>
                            <div class="form-group">
                                <label class="form-label">每盒年持有成本 H（元）</label>
                                <input type="number" name="holding_cost" class="form-input"
                                    value="<?= htmlspecialchars($_POST['holding_cost'] ?? '150') ?>" step="1" min="0">
                                <div class="form-hint">文件示範：150 元/盒/年（含倉儲/資金/效期風險）</div>
                            </div>
                            <div class="form-group">
                                <label class="form-label">目前生產批次（盒）</label>
                                <input type="number" name="current_batch" class="form-input"
                                    value="<?= htmlspecialchars($_POST['current_batch'] ?? '6000') ?>" step="1" min="0">
                                <div class="form-hint">文件示範：目前批次 6,000 盒（偏大）</div>
                            </div>
                        </div>
                        <div style="margin-top:16px">
                            <button type="submit" class="btn btn-orange">⚙️ 計算最佳 EOQ</button>
                        </div>
                    </form>
                </div>

                <!-- EOQ 結果 -->
                <div class="card">
                    <div class="card-header">
                        <div class="card-title">EOQ 計算結果</div>
                    </div>
                    <?php if ($eoq_result): ?>
                    <div class="result-panel success">
                        <div class="r-label">最佳生產批次量（EOQ）</div>
                        <div class="r-value"><?= number_format(round($eoq_result['eoq'])) ?> 盒</div>
                        <div class="r-desc">
                            = √（2 × <?= number_format($eoq_result['D']) ?> × <?= number_format($eoq_result['S']) ?> ÷ <?= $eoq_result['H'] ?>）
                        </div>
                    </div>

                    <div class="grid grid-2" style="margin-top:14px;gap:12px">
                        <div style="background:#f0fff4;border-radius:8px;padding:14px">
                            <div style="font-size:11px;color:#718096;font-weight:700;margin-bottom:6px">EOQ 最佳批次年總成本</div>
                            <div style="font-size:20px;font-weight:800;color:#276749">NT$ <?= number_format($eoq_result['eoq_total_cost']) ?></div>
                            <div style="font-size:12px;color:#718096;margin-top:4px">
                                訂購：$<?= number_format(round($eoq_result['eoq_order_cost'])) ?> ＋
                                持有：$<?= number_format(round($eoq_result['eoq_holding_cost'])) ?>
                            </div>
                        </div>
                        <div style="background:<?= $eoq_result['cur_total_cost'] > $eoq_result['eoq_total_cost'] ? '#fff5f5' : '#f0fff4' ?>;border-radius:8px;padding:14px">
                            <div style="font-size:11px;color:#718096;font-weight:700;margin-bottom:6px">目前批次（<?= number_format($eoq_result['current_batch']) ?> 盒）年總成本</div>
                            <div style="font-size:20px;font-weight:800;color:<?= $eoq_result['cur_total_cost'] > $eoq_result['eoq_total_cost'] ? '#742a2a' : '#276749' ?>">
                                NT$ <?= number_format($eoq_result['cur_total_cost']) ?>
                            </div>
                            <div style="font-size:12px;color:#718096;margin-top:4px">
                                訂購：$<?= number_format(round($eoq_result['cur_order_cost'])) ?> ＋
                                持有：$<?= number_format(round($eoq_result['cur_holding_cost'])) ?>
                            </div>
                        </div>
                    </div>

                    <?php if ($eoq_result['saving'] > 0): ?>
                    <div class="success-box" style="margin-top:12px">
                        🎉 <strong>調整為 EOQ 批次後，每年可節省約 NT$ <?= number_format(round($eoq_result['saving'])) ?> 元！</strong><br>
                        目前批次偏大，建議縮小至 <?= number_format(round($eoq_result['eoq'])) ?> 盒以降低持有成本與效期風險。
                    </div>
                    <?php elseif ($eoq_result['saving'] < -1000): ?>
                    <div class="warn-box" style="margin-top:12px">
                        ⚠️ 目前批次偏小，每次開機成本較高。建議增加至 <?= number_format(round($eoq_result['eoq'])) ?> 盒。
                    </div>
                    <?php else: ?>
                    <div class="success-box" style="margin-top:12px">
                        ✅ 目前批次量已接近最佳 EOQ，成本控制良好！
                    </div>
                    <?php endif; ?>

                    <!-- EOQ 比較圖 -->
                    <div class="chart-wrap" style="height:160px;margin-top:14px">
                        <canvas id="eoqChart"></canvas>
                    </div>
                    <?php else: ?>
                    <div style="text-align:center;padding:40px 20px;color:#a0aec0">
                        <div style="font-size:48px;margin-bottom:12px">⚙️</div>
                        <div style="font-size:14px">預設值為文件示範數據（15,000 盒/年）<br>點擊計算查看最佳批次量</div>
                    </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- C-2 安全庫存計算器 -->
            <div class="section-title">🛡️ C-2 安全庫存模型</div>
            <div class="formula-box">
                <div class="f-title">安全庫存公式</div>
                <span class="hl">安全庫存</span> = 日平均銷量 × 安全天數<br>
                <span class="hl">再訂購點</span> = 日平均銷量 × （前置天數 + 安全天數）
            </div>

            <div class="grid grid-2">
                <!-- 安全庫存輸入 -->
                <div class="card">
                    <div class="card-header">
                        <div class="card-title">安全庫存計算</div>
                        <div class="card-subtitle">設定斷貨預警與旺季備貨水位</div>
                    </div>
                    <form method="post">
                        <input type="hidden" name="calc_ss" value="1">
                        <div class="form-grid form-grid-2">
                            <div class="form-group">
                                <label class="form-label">日平均銷量（盒/天）</label>
                                <input type="number" name="daily_sales" class="form-input"
                                    value="<?= htmlspecialchars($_POST['daily_sales'] ?? '41') ?>" step="0.1" min="0">
                                <div class="form-hint">年銷 15,000 盒 → 日均 ≈ 41 盒</div>
                            </div>
                            <div class="form-group">
                                <label class="form-label">安全天數（天）</label>
                                <input type="number" name="safety_days" class="form-input"
                                    value="<?= htmlspecialchars($_POST['safety_days'] ?? '14') ?>" step="1" min="0">
                                <div class="form-hint">旺季建議 14–30 天</div>
                            </div>
                            <div class="form-group">
                                <label class="form-label">生產前置天數（天）</label>
                                <input type="number" name="lead_days" class="form-input"
                                    value="<?= htmlspecialchars($_POST['lead_days'] ?? '10') ?>" step="1" min="0">
                                <div class="form-hint">從下單到到貨的天數</div>
                            </div>
                            <div class="form-group">
                                <label class="form-label">每盒成本（元）</label>
                                <input type="number" name="unit_price" class="form-input"
                                    value="<?= htmlspecialchars($_POST['unit_price'] ?? '1240') ?>" step="1" min="0">
                                <div class="form-hint">計算安全庫存資金佔用</div>
                            </div>
                        </div>
                        <div style="margin-top:16px">
                            <button type="submit" class="btn btn-primary">🛡️ 計算安全庫存</button>
                        </div>
                    </form>
                </div>

                <!-- 安全庫存結果 -->
                <div class="card">
                    <div class="card-header">
                        <div class="card-title">安全庫存計算結果</div>
                    </div>
                    <?php if ($ss_result): ?>
                    <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px">
                        <div style="background:#f0fff4;border-radius:10px;padding:16px">
                            <div style="font-size:11px;color:#718096;font-weight:700;margin-bottom:6px">安全庫存水位</div>
                            <div style="font-size:28px;font-weight:800;color:#276749"><?= number_format(round($ss_result['safety_stock'])) ?></div>
                            <div style="font-size:12px;color:#718096;margin-top:4px">盒（建議最低存量）</div>
                        </div>
                        <div style="background:#ebf8ff;border-radius:10px;padding:16px">
                            <div style="font-size:11px;color:#718096;font-weight:700;margin-bottom:6px">再訂購觸發點</div>
                            <div style="font-size:28px;font-weight:800;color:#2b6cb0"><?= number_format(round($ss_result['reorder_point'])) ?></div>
                            <div style="font-size:12px;color:#718096;margin-top:4px">盒（庫存低於此值需立即下單）</div>
                        </div>
                        <?php if ($ss_result['unit_price'] > 0): ?>
                        <div style="background:#fffbeb;border-radius:10px;padding:16px;grid-column:1/-1">
                            <div style="font-size:11px;color:#718096;font-weight:700;margin-bottom:6px">安全庫存資金佔用</div>
                            <div style="font-size:28px;font-weight:800;color:#744210">
                                NT$ <?= number_format($ss_result['safety_stock_cost']) ?>
                                <span style="font-size:14px;font-weight:400;color:#718096">
                                    （<?= number_format($ss_result['safety_stock_cost']/10000, 1) ?> 萬元）
                                </span>
                            </div>
                        </div>
                        <?php endif; ?>
                    </div>
                    <div class="info-box" style="margin-top:14px">
                        💡 當庫存低於 <strong><?= number_format(round($ss_result['reorder_point'])) ?> 盒</strong> 時，應立即啟動生產，否則 <?= $ss_result['lead_days'] ?> 天後可能斷貨。
                    </div>
                    <?php else: ?>
                    <div style="text-align:center;padding:40px 20px;color:#a0aec0">
                        <div style="font-size:48px;margin-bottom:12px">🛡️</div>
                        <div style="font-size:14px">填入左側數據後計算<br>預設值為年銷 15,000 盒示範</div>
                    </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- C-3 庫存健康度 -->
            <div class="section-title">📊 C-3 庫存健康指標面板</div>

            <div class="grid grid-2">
                <!-- 庫存健康輸入 -->
                <div class="card">
                    <div class="card-header">
                        <div class="card-title">輸入庫存數據</div>
                        <div class="card-subtitle">自動計算庫存健康評分</div>
                    </div>
                    <form method="post">
                        <input type="hidden" name="calc_inv" value="1">
                        <div class="form-grid form-grid-2">
                            <div class="form-group">
                                <label class="form-label">年銷售成本 COGS（萬元）</label>
                                <input type="number" name="cogs" class="form-input"
                                    value="<?= htmlspecialchars($_POST['cogs'] ?? '1860') ?>" step="1" min="0">
                            </div>
                            <div class="form-group">
                                <label class="form-label">平均庫存金額（萬元）</label>
                                <input type="number" name="avg_inv" class="form-input"
                                    value="<?= htmlspecialchars($_POST['avg_inv'] ?? '750') ?>" step="1" min="0">
                            </div>
                            <div class="form-group">
                                <label class="form-label">滯銷比例（%）</label>
                                <input type="number" name="stale_pct" class="form-input"
                                    value="<?= htmlspecialchars($_POST['stale_pct'] ?? '8') ?>" step="0.1" min="0" max="100">
                                <div class="form-hint">超過 90 天未銷售的庫存比例</div>
                            </div>
                            <div class="form-group">
                                <label class="form-label">即將過期比例（%）</label>
                                <input type="number" name="expire_pct" class="form-input"
                                    value="<?= htmlspecialchars($_POST['expire_pct'] ?? '5') ?>" step="0.1" min="0" max="100">
                                <div class="form-hint">60 天內即將到期的庫存比例</div>
                            </div>
                            <div class="form-group" style="grid-column:1/-1">
                                <label class="form-label">年營收（萬元）</label>
                                <input type="number" name="total_rev" class="form-input"
                                    value="<?= htmlspecialchars($_POST['total_rev'] ?? '3000') ?>" step="1" min="0">
                            </div>
                        </div>
                        <div style="margin-top:16px">
                            <button type="submit" class="btn btn-primary">📊 產生庫存健康報告</button>
                        </div>
                    </form>
                </div>

                <!-- 庫存健康結果 -->
                <div class="card">
                    <div class="card-header">
                        <div class="card-title">庫存健康報告</div>
                    </div>
                    <?php if ($inv_result): ?>
                    <!-- 健康評分 -->
                    <div style="text-align:center;padding:16px 0;border-bottom:1px solid #f0f4f8;margin-bottom:16px">
                        <div style="font-size:12px;color:#718096;font-weight:700;text-transform:uppercase;margin-bottom:6px">庫存健康評分</div>
                        <div style="font-size:56px;font-weight:900;color:<?= $inv_result['health_status'] === 'green' ? '#38a169' : ($inv_result['health_status'] === 'yellow' ? '#c05621' : '#e53e3e') ?>;line-height:1">
                            <?= round($inv_result['health_score']) ?>
                        </div>
                        <div style="font-size:14px;font-weight:700;margin-top:4px">
                            <span class="health-dot <?= $inv_result['health_status'] ?>"></span>
                            <?= $inv_result['health_label'] ?>（滿分 100）
                        </div>
                        <div style="margin-top:10px;background:#f7fafc;border-radius:8px;height:12px;overflow:hidden">
                            <div style="height:100%;width:<?= round($inv_result['health_score']) ?>%;background:<?= $inv_result['health_status'] === 'green' ? '#48bb78' : ($inv_result['health_status'] === 'yellow' ? '#ed8936' : '#fc8181') ?>;border-radius:8px"></div>
                        </div>
                    </div>
                    <div class="grid grid-2" style="gap:10px">
                        <?php
                        $metrics = [
                            ['庫存周轉率', number_format($inv_result['turnover'],2).' 次/年',
                             $inv_result['turnover'] >= 4 ? 'green' : ($inv_result['turnover'] >= 2.5 ? 'yellow' : 'red'),
                             '建議 ≥ 4x'],
                            ['庫存天數', round($inv_result['inv_days']).' 天',
                             $inv_result['inv_days'] <= 90 ? 'green' : ($inv_result['inv_days'] <= 120 ? 'yellow' : 'red'),
                             '建議 ≤ 90 天'],
                            ['滯銷比例', $inv_result['stale_pct'].'%',
                             $inv_result['stale_pct'] <= 5 ? 'green' : ($inv_result['stale_pct'] <= 10 ? 'yellow' : 'red'),
                             '建議 ≤ 5%'],
                            ['即將過期', $inv_result['expire_pct'].'%',
                             $inv_result['expire_pct'] <= 3 ? 'green' : ($inv_result['expire_pct'] <= 7 ? 'yellow' : 'red'),
                             '建議 ≤ 3%'],
                            ['庫存/營收比', number_format($inv_result['inv_ratio'],1).'%',
                             $inv_result['inv_ratio'] <= 20 ? 'green' : ($inv_result['inv_ratio'] <= 30 ? 'yellow' : 'red'),
                             '建議 ≤ 20%'],
                        ];
                        foreach ($metrics as [$label, $value, $status, $hint]): ?>
                        <div style="background:#f7fafc;border-radius:8px;padding:12px">
                            <div style="display:flex;align-items:center;gap:6px;font-size:12px;color:#718096;margin-bottom:4px">
                                <span class="health-dot <?= $status ?>"></span> <?= $label ?>
                            </div>
                            <div style="font-size:20px;font-weight:800;color:#2d3748"><?= $value ?></div>
                            <div style="font-size:11px;color:#a0aec0;margin-top:2px"><?= $hint ?></div>
                        </div>
                        <?php endforeach; ?>
                    </div>

                    <?php if ($inv_result['inv_days'] > 120): ?>
                    <div class="warn-box mt-sm">
                        ⚠️ 庫存天數 <?= round($inv_result['inv_days']) ?> 天，壓貨過多。建議運用 EOQ 模型優化批次，並考慮促銷活動消化庫存。
                    </div>
                    <?php endif; ?>

                    <?php else: ?>
                    <div style="text-align:center;padding:40px 20px;color:#a0aec0">
                        <div style="font-size:48px;margin-bottom:12px">📊</div>
                        <div style="font-size:14px">填入庫存數據後<br>系統將自動產生健康評分報告</div>
                    </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- C-4 銷量預測摘要 -->
            <div class="section-title">📅 C-4 銷量預測模型</div>
            <div class="card">
                <div class="card-header">
                    <div class="card-title">下季度銷量預測影響因子</div>
                    <div class="card-subtitle">系統綜合以下因素預測備貨量</div>
                </div>
                <div class="grid grid-3">
                    <?php
                    $factors = [
                        ['🌤️', '季節波動', '滴雞精旺季集中在秋冬（Q4/Q1），建議旺季前 2–3 個月提前備貨。'],
                        ['📣', '行銷活動', '大型行銷活動（節慶促銷、KOL 合作）通常帶動 20–50% 銷量增長。'],
                        ['📈', '通路成長率', '記錄各通路歷史月成長率，預測下一季各通路貢獻比例。'],
                        ['🔄', '回購週期', '平均 4–6 週一次回購，用於預測穩定的基礎銷售量。'],
                        ['🏭', '生產排程建議', '結合 EOQ 與安全庫存，自動建議最佳生產時間點與批次大小。'],
                        ['🎯', '行銷加碼建議', '根據 LTV/CAC 比率，建議廣告預算是否可加碼及建議額度。'],
                    ];
                    foreach ($factors as [$icon, $title, $desc]): ?>
                    <div style="background:#f7fafc;border-radius:10px;padding:18px">
                        <div style="font-size:24px;margin-bottom:10px"><?= $icon ?></div>
                        <div style="font-size:14px;font-weight:700;margin-bottom:6px"><?= $title ?></div>
                        <div style="font-size:13px;color:#718096;line-height:1.6"><?= $desc ?></div>
                    </div>
                    <?php endforeach; ?>
                </div>
                <div class="info-box mt-sm">
                    💡 <strong>決策建議：</strong>結合 EOQ（最佳批次）× 安全庫存（防斷貨）× 季節預測，讓每次備貨決策都有數字依據，而不是憑經驗判斷。
                </div>
            </div>

        </div>
    </div>
</div>

<script>
<?php if ($eoq_result): ?>
// EOQ 成本比較圖
new Chart(document.getElementById('eoqChart'), {
    type: 'bar',
    data: {
        labels: ['EOQ 批次（最佳）', '目前批次'],
        datasets: [
            {
                label: '訂購成本',
                data: [<?= round($eoq_result['eoq_order_cost']) ?>, <?= round($eoq_result['cur_order_cost']) ?>],
                backgroundColor: '#63b3ed', borderRadius: 4
            },
            {
                label: '持有成本',
                data: [<?= round($eoq_result['eoq_holding_cost']) ?>, <?= round($eoq_result['cur_holding_cost']) ?>],
                backgroundColor: '#f6ad55', borderRadius: 4
            }
        ]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: { position: 'bottom', labels: { font: { size: 11 }, padding: 10, usePointStyle: true } },
            tooltip: { callbacks: { label: ctx => ` ${ctx.dataset.label}：NT$ ${ctx.parsed.y.toLocaleString()}` } }
        },
        scales: {
            x: { stacked: true, grid: { display: false } },
            y: { stacked: true, grid: { color: '#f0f4f8' }, ticks: { callback: v => 'NT$ '+v.toLocaleString() } }
        }
    }
});
<?php endif; ?>
</script>
</body>
</html>
