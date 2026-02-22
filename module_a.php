<?php
// ── 模組A：損益視覺化戰情室 ──
// 真實毛利 = 銷售收入 − 產品成本 − 通路抽成 − 廣告費 − 折扣 − 物流 − 退貨成本

$result = null;
$bep    = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['calc_margin'])) {
    $revenue      = (float)($_POST['revenue']      ?? 0) * 10000;  // 輸入萬元
    $cogs_pct     = (float)($_POST['cogs_pct']     ?? 0) / 100;
    $channel_pct  = (float)($_POST['channel_pct']  ?? 0) / 100;
    $ad_pct       = (float)($_POST['ad_pct']       ?? 0) / 100;
    $discount_pct = (float)($_POST['discount_pct'] ?? 0) / 100;
    $ship_pct     = (float)($_POST['ship_pct']     ?? 0) / 100;
    $return_pct   = (float)($_POST['return_pct']   ?? 0) / 100;
    $fixed_cost   = (float)($_POST['fixed_cost']   ?? 0) * 10000;

    $cogs       = $revenue * $cogs_pct;
    $channel    = $revenue * $channel_pct;
    $ad         = $revenue * $ad_pct;
    $discount   = $revenue * $discount_pct;
    $ship       = $revenue * $ship_pct;
    $return_c   = $revenue * $return_pct;

    $gross_margin_raw = $revenue - $cogs;
    $true_margin      = $revenue - $cogs - $channel - $ad - $discount - $ship - $return_c;
    $net_profit       = $true_margin - $fixed_cost;
    $true_margin_pct  = $revenue > 0 ? ($true_margin / $revenue) * 100 : 0;
    $net_margin_pct   = $revenue > 0 ? ($net_profit  / $revenue) * 100 : 0;

    // BEP 損益平衡點
    $variable_cost_pct = $cogs_pct + $channel_pct + $ad_pct + $discount_pct + $ship_pct + $return_pct;
    $contribution_ratio = 1 - $variable_cost_pct;
    $bep_revenue = $contribution_ratio > 0 ? $fixed_cost / $contribution_ratio : 0;

    $result = compact(
        'revenue','cogs','channel','ad','discount','ship','return_c',
        'gross_margin_raw','true_margin','net_profit',
        'true_margin_pct','net_margin_pct','bep_revenue',
        'variable_cost_pct','contribution_ratio','fixed_cost'
    );
}

// 預設通路示範資料（文件中的案例）
$channels = [
    ['name'=>'官網直售',  'revenue'=>12000000, 'cogs_pct'=>62, 'channel_pct'=>0,  'ad_pct'=>8,  'discount_pct'=>3, 'ship_pct'=>2, 'return_pct'=>1],
    ['name'=>'經銷商',    'revenue'=>9000000,  'cogs_pct'=>62, 'channel_pct'=>15, 'ad_pct'=>2,  'discount_pct'=>5, 'ship_pct'=>2, 'return_pct'=>1],
    ['name'=>'團購平台',  'revenue'=>9000000,  'cogs_pct'=>62, 'channel_pct'=>25, 'ad_pct'=>3,  'discount_pct'=>10,'ship_pct'=>5, 'return_pct'=>2],
];

foreach ($channels as &$ch) {
    $r = $ch['revenue'];
    $ch['cogs']    = $r * $ch['cogs_pct']    / 100;
    $ch['channel'] = $r * $ch['channel_pct'] / 100;
    $ch['ad']      = $r * $ch['ad_pct']      / 100;
    $ch['disc']    = $r * $ch['discount_pct']/ 100;
    $ch['ship']    = $r * $ch['ship_pct']    / 100;
    $ch['ret']     = $r * $ch['return_pct']  / 100;
    $ch['true_margin'] = $r - $ch['cogs'] - $ch['channel'] - $ch['ad'] - $ch['disc'] - $ch['ship'] - $ch['ret'];
    $ch['true_pct']    = round($ch['true_margin'] / $r * 100, 1);
}
unset($ch);
?>
<!DOCTYPE html>
<html lang="zh-TW">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>模組A：損益戰情室 - 滴雞精財務系統</title>
    <link rel="stylesheet" href="style.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4/dist/chart.umd.min.js"></script>
</head>
<body>
<div class="wrapper">
    <?php include 'sidebar.php'; ?>

    <div class="main-content">
        <div class="topbar">
            <div class="topbar-title">
                <h2>💰 模組A：損益視覺化戰情室</h2>
                <div class="breadcrumb">滴雞精財務系統 / 模組A / 損益分析</div>
            </div>
            <div class="topbar-right">
                <span class="update-badge">A-1 × A-2 × A-3</span>
            </div>
        </div>

        <div class="content">

            <!-- A-1 數據整合狀態 -->
            <div class="section-title">📥 A-1 數據自動整合機制</div>
            <div class="card">
                <div class="card-header">
                    <div>
                        <div class="card-title">數據來源整合狀態</div>
                        <div class="card-subtitle">生產、銷售、成本三大資料已整合</div>
                    </div>
                    <span class="badge badge-green">● 資料同步正常</span>
                </div>
                <div class="grid grid-3">
                    <?php
                    $sources = [
                        ['🏭 生產資料', 'green',  ['原料成本','加工成本','包裝成本','批次成本','BOM 結構']],
                        ['🛒 銷售資料', 'green',  ['官網銷售','團購銷售','經銷商銷售','平台抽成','折扣金額']],
                        ['💸 成本資料', 'green',  ['物流費','退貨成本','通路抽成','固定營運費用','廣告費']],
                    ];
                    foreach ($sources as [$title, $status, $items]): ?>
                    <div style="background:#f7fafc;border-radius:10px;padding:16px">
                        <div style="display:flex;align-items:center;gap:8px;margin-bottom:12px;font-weight:700;font-size:14px">
                            <span class="health-dot <?= $status ?>"></span> <?= $title ?>
                        </div>
                        <ul style="list-style:none;font-size:13px;color:#4a5568">
                            <?php foreach ($items as $item): ?>
                            <li style="padding:3px 0;border-bottom:1px solid #e2e8f0">✓ <?= $item ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                    <?php endforeach; ?>
                </div>
                <div class="info-box mt-sm">
                    💡 <strong>A-1 功能說明：</strong>把分散在不同表格的資料，全部整合成一個能看懂的經營畫面。系統支援 Excel 自動清洗與標準化、多來源數據合併、自動錯誤檢查、數據版本記錄。
                </div>
            </div>

            <!-- A-2 通路損益比較表 -->
            <div class="section-title">📊 A-2 多維度損益分析 — 通路別毛利比較</div>
            <div class="grid grid-2">
                <div class="card">
                    <div class="card-header">
                        <div>
                            <div class="card-title">通路別真實毛利分析</div>
                            <div class="card-subtitle">扣除所有隱性成本後的實際獲利</div>
                        </div>
                    </div>
                    <div class="table-wrap">
                        <table>
                            <thead>
                                <tr>
                                    <th>通路</th>
                                    <th class="text-right">營收</th>
                                    <th class="text-right">真實毛利</th>
                                    <th class="text-right">毛利率</th>
                                    <th class="text-center">評等</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($channels as $ch):
                                    $is_loss  = $ch['true_margin'] < 0;
                                    $is_ok    = $ch['true_pct'] >= 20;
                                    $badge    = $is_loss ? 'badge-red' : ($is_ok ? 'badge-green' : 'badge-yellow');
                                    $label    = $is_loss ? '⚠ 虧損' : ($is_ok ? '優質' : '尚可');
                                    $color    = $is_loss ? 'text-red' : 'text-green';
                                ?>
                                <tr>
                                    <td><strong><?= htmlspecialchars($ch['name']) ?></strong></td>
                                    <td class="text-right"><?= number_format($ch['revenue']/10000) ?> 萬</td>
                                    <td class="text-right font-bold <?= $color ?>">
                                        <?= $ch['true_margin'] >= 0 ? '+' : '' ?><?= number_format($ch['true_margin']/10000) ?> 萬
                                    </td>
                                    <td class="text-right <?= $color ?>"><?= $ch['true_pct'] ?>%</td>
                                    <td class="text-center"><span class="badge <?= $badge ?>"><?= $label ?></span></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- 通路毛利長條圖 -->
                <div class="card">
                    <div class="card-header">
                        <div class="card-title">通路真實毛利視覺化</div>
                        <div class="card-subtitle">各通路扣除隱性成本後淨利（萬元）</div>
                    </div>
                    <div class="chart-wrap" style="height:220px">
                        <canvas id="channelChart"></canvas>
                    </div>
                </div>
            </div>

            <!-- 成本拆解詳細表 -->
            <div class="card mt-md">
                <div class="card-header">
                    <div class="card-title">各通路成本明細拆解</div>
                    <div class="card-subtitle">了解每個成本項目吃掉多少毛利</div>
                </div>
                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th>通路</th>
                                <th class="text-right">營收</th>
                                <th class="text-right">產品成本</th>
                                <th class="text-right">通路抽成</th>
                                <th class="text-right">廣告費</th>
                                <th class="text-right">折扣</th>
                                <th class="text-right">物流</th>
                                <th class="text-right">退貨</th>
                                <th class="text-right font-bold">真實毛利</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($channels as $ch):
                                $is_loss = $ch['true_margin'] < 0; ?>
                            <tr>
                                <td><strong><?= htmlspecialchars($ch['name']) ?></strong></td>
                                <td class="text-right"><?= number_format($ch['revenue']/10000) ?> 萬</td>
                                <td class="text-right text-red"><?= number_format($ch['cogs']/10000) ?> 萬</td>
                                <td class="text-right text-red"><?= number_format($ch['channel']/10000) ?> 萬</td>
                                <td class="text-right text-red"><?= number_format($ch['ad']/10000) ?> 萬</td>
                                <td class="text-right text-red"><?= number_format($ch['disc']/10000) ?> 萬</td>
                                <td class="text-right text-red"><?= number_format($ch['ship']/10000) ?> 萬</td>
                                <td class="text-right text-red"><?= number_format($ch['ret']/10000) ?> 萬</td>
                                <td class="text-right font-bold <?= $is_loss ? 'text-red' : 'text-green' ?>">
                                    <?= $ch['true_margin'] >= 0 ? '+' : '' ?><?= number_format($ch['true_margin']/10000) ?> 萬
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- A-3 真實毛利計算機 -->
            <div class="section-title">🔢 A-3 真實毛利計算模型</div>

            <div class="formula-box">
                <div class="f-title">真實毛利公式</div>
                <span class="hl">真實毛利</span> = 銷售收入 − 產品成本 − 通路抽成 − 廣告費 − 折扣 − 物流費 − 退貨成本<br>
                <span class="hl">淨利潤</span>    = 真實毛利 − 固定成本分攤<br>
                <span class="hl">損益平衡點</span> = 固定成本 ÷ （1 − 變動成本率）
            </div>

            <div class="grid grid-2">
                <!-- 輸入表單 -->
                <div class="card">
                    <div class="card-header">
                        <div class="card-title">輸入通路數據，計算真實毛利</div>
                    </div>
                    <form method="post">
                        <input type="hidden" name="calc_margin" value="1">
                        <div class="form-grid form-grid-2">
                            <div class="form-group">
                                <label class="form-label">通路營收（萬元）</label>
                                <input type="number" name="revenue" class="form-input" value="<?= htmlspecialchars($_POST['revenue'] ?? '900') ?>" step="0.1" min="0">
                            </div>
                            <div class="form-group">
                                <label class="form-label">產品成本率（%）</label>
                                <input type="number" name="cogs_pct" class="form-input" value="<?= htmlspecialchars($_POST['cogs_pct'] ?? '62') ?>" step="0.1" min="0" max="100">
                                <div class="form-hint">例：62 代表成本佔營收 62%</div>
                            </div>
                            <div class="form-group">
                                <label class="form-label">通路抽成（%）</label>
                                <input type="number" name="channel_pct" class="form-input" value="<?= htmlspecialchars($_POST['channel_pct'] ?? '25') ?>" step="0.1" min="0" max="100">
                            </div>
                            <div class="form-group">
                                <label class="form-label">廣告費（%）</label>
                                <input type="number" name="ad_pct" class="form-input" value="<?= htmlspecialchars($_POST['ad_pct'] ?? '3') ?>" step="0.1" min="0" max="100">
                            </div>
                            <div class="form-group">
                                <label class="form-label">折扣（%）</label>
                                <input type="number" name="discount_pct" class="form-input" value="<?= htmlspecialchars($_POST['discount_pct'] ?? '10') ?>" step="0.1" min="0" max="100">
                            </div>
                            <div class="form-group">
                                <label class="form-label">物流費（%）</label>
                                <input type="number" name="ship_pct" class="form-input" value="<?= htmlspecialchars($_POST['ship_pct'] ?? '5') ?>" step="0.1" min="0" max="100">
                            </div>
                            <div class="form-group">
                                <label class="form-label">退貨成本（%）</label>
                                <input type="number" name="return_pct" class="form-input" value="<?= htmlspecialchars($_POST['return_pct'] ?? '2') ?>" step="0.1" min="0" max="100">
                            </div>
                            <div class="form-group">
                                <label class="form-label">固定成本分攤（萬元/期）</label>
                                <input type="number" name="fixed_cost" class="form-input" value="<?= htmlspecialchars($_POST['fixed_cost'] ?? '50') ?>" step="0.1" min="0">
                                <div class="form-hint">例：房租、薪資、固定費用</div>
                            </div>
                        </div>
                        <div style="margin-top:18px">
                            <button type="submit" class="btn btn-primary">⚡ 計算真實毛利</button>
                        </div>
                    </form>
                </div>

                <!-- 計算結果 -->
                <div class="card">
                    <div class="card-header">
                        <div class="card-title">計算結果</div>
                        <div class="card-subtitle">
                            <?= $result ? '✅ 計算完成' : '📌 請填入左側數據後按計算' ?>
                        </div>
                    </div>
                    <?php if ($result): ?>
                    <div style="display:flex;flex-direction:column;gap:8px">
                        <?php
                        $rows = [
                            ['銷售收入',   $result['revenue'],       ''],
                            ['− 產品成本', -$result['cogs'],         'text-red'],
                            ['− 通路抽成', -$result['channel'],      'text-red'],
                            ['− 廣告費',   -$result['ad'],           'text-red'],
                            ['− 折扣',     -$result['discount'],     'text-red'],
                            ['− 物流費',   -$result['ship'],         'text-red'],
                            ['− 退貨成本', -$result['return_c'],     'text-red'],
                        ];
                        foreach ($rows as [$label, $val, $cls]): ?>
                        <div style="display:flex;justify-content:space-between;font-size:14px;padding:6px 0;border-bottom:1px solid #f0f4f8">
                            <span><?= $label ?></span>
                            <span class="<?= $cls ?> font-bold"><?= $val >= 0 ? '' : '' ?><?= number_format($val/10000, 1) ?> 萬</span>
                        </div>
                        <?php endforeach; ?>

                        <?php
                        $is_loss = $result['true_margin'] < 0;
                        $panel   = $is_loss ? 'danger' : ($result['true_margin_pct'] >= 15 ? 'success' : 'warning');
                        ?>
                        <div class="result-panel <?= $panel ?>">
                            <div class="r-label">真實毛利</div>
                            <div class="r-value"><?= $result['true_margin'] >= 0 ? '+' : '' ?><?= number_format($result['true_margin']/10000, 1) ?> 萬元（<?= number_format($result['true_margin_pct'], 1) ?>%）</div>
                            <?php if ($is_loss): ?>
                            <div class="r-desc">⚠️ 此通路正在虧損！建議立即停止或重新談判條件。</div>
                            <?php elseif ($result['true_margin_pct'] < 15): ?>
                            <div class="r-desc">⚠️ 毛利率偏低，需謹慎評估是否繼續投入。</div>
                            <?php else: ?>
                            <div class="r-desc">✅ 此通路獲利健康，可考慮加大投入。</div>
                            <?php endif; ?>
                        </div>

                        <div class="result-panel <?= $result['net_profit'] < 0 ? 'danger' : 'info' ?>">
                            <div class="r-label">淨利潤（扣固定成本）</div>
                            <div class="r-value"><?= $result['net_profit'] >= 0 ? '+' : '' ?><?= number_format($result['net_profit']/10000, 1) ?> 萬元（<?= number_format($result['net_margin_pct'], 1) ?>%）</div>
                        </div>

                        <?php if ($result['bep_revenue'] > 0): ?>
                        <div class="result-panel info">
                            <div class="r-label">損益平衡點（BEP）</div>
                            <div class="r-value"><?= number_format($result['bep_revenue']/10000, 1) ?> 萬元</div>
                            <div class="r-desc">營收需超過此金額才能開始獲利。目前營收
                                <?= $result['revenue'] >= $result['bep_revenue'] ? '✅ 超過' : '❌ 未達' ?> BEP。
                            </div>
                        </div>
                        <?php endif; ?>
                    </div>
                    <?php else: ?>
                    <div style="text-align:center;padding:40px 20px;color:#a0aec0">
                        <div style="font-size:48px;margin-bottom:12px">📋</div>
                        <div style="font-size:14px">預設值為文件中「團購通路」案例<br>可直接點擊計算查看結果</div>
                    </div>
                    <?php endif; ?>
                </div>
            </div>

        </div>
    </div>
</div>

<script>
// 通路毛利長條圖
const labels  = <?= json_encode(array_column($channels, 'name')) ?>;
const margins = <?= json_encode(array_map(fn($c) => round($c['true_margin']/10000,1), $channels)) ?>;
const colors  = margins.map(v => v < 0 ? '#fc8181' : '#48bb78');

new Chart(document.getElementById('channelChart'), {
    type: 'bar',
    data: {
        labels,
        datasets: [{
            label: '真實毛利（萬元）',
            data: margins,
            backgroundColor: colors,
            borderRadius: 6,
            borderWidth: 0
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: { display: false },
            tooltip: { callbacks: { label: ctx => ` ${ctx.parsed.y} 萬元` } }
        },
        scales: {
            y: {
                grid: { color: '#f0f4f8' },
                ticks: { callback: v => v + ' 萬' }
            },
            x: { grid: { display: false } }
        }
    }
});
</script>
</body>
</html>
