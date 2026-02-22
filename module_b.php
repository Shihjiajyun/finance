<?php
// ── 模組B：財務顧問陪跑與現金流預測 ──

// B-2 LTV 計算
$ltv_result = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['calc_ltv'])) {
    $avg_order    = (float)($_POST['avg_order']    ?? 0);
    $freq         = (float)($_POST['freq']         ?? 0);
    $retention    = (float)($_POST['retention']    ?? 0);
    $margin_pct   = (float)($_POST['margin_pct']   ?? 0) / 100;
    $churn_rate   = (float)($_POST['churn_rate']   ?? 0) / 100;
    $ad_spend     = (float)($_POST['ad_spend']     ?? 0) * 10000;
    $new_customers= (float)($_POST['new_customers']?? 0);

    // 公式1: LTV = 平均訂單金額 × 年購買次數 × 留存年數 × 毛利率
    $ltv1 = $avg_order * $freq * $retention * $margin_pct;

    // 公式2: LTV = (ARPU × Gross Margin) / Churn Rate
    $arpu = $avg_order * $freq;
    $ltv2 = ($churn_rate > 0) ? ($arpu * $margin_pct) / $churn_rate : 0;

    $ltv_used   = $ltv1;  // 主要使用公式1
    $cac        = ($new_customers > 0) ? $ad_spend / $new_customers : 0;
    $ltv_cac    = ($cac > 0) ? $ltv_used / $cac : 0;
    $cac_max    = $ltv_used * 0.65;  // 建議最高 CAC = LTV × 65%

    $ltv_status = $ltv_cac >= 4 ? 'success' : ($ltv_cac >= 2.5 ? 'warning' : 'danger');
    $ltv_msg    = $ltv_cac >= 4 ? '廣告投資效益非常健康！' :
                  ($ltv_cac >= 2.5 ? '廣告效益尚可，注意不要繼續下滑。' : '⚠️ 廣告效益偏低，建議優化或縮減預算。');

    $ltv_result = compact('avg_order','freq','retention','margin_pct','churn_rate',
                          'ltv1','ltv2','ltv_used','cac','ltv_cac','cac_max',
                          'ad_spend','new_customers','ltv_status','ltv_msg');
}

// B-1 現金流預測
$cf_result = null;
$cf_chart  = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['calc_cf'])) {
    $current_cash = (float)($_POST['current_cash'] ?? 0) * 10000;
    $monthly_rev  = (float)($_POST['monthly_rev']  ?? 0) * 10000;
    $ar_days      = (int)  ($_POST['ar_days']      ?? 30);   // 回款天數
    $fixed_cost   = (float)($_POST['fixed_cost']   ?? 0) * 10000;
    $ad_monthly   = (float)($_POST['ad_monthly']   ?? 0) * 10000;
    $procurement  = (float)($_POST['procurement']  ?? 0) * 10000;  // 採購支出（月）
    $growth_rate  = (float)($_POST['growth_rate']  ?? 0) / 100;   // 月成長率

    // 回款折扣：回款天數越長，本月現金入帳越少
    $collection_rate = 1 - ($ar_days / 60) * 0.3;  // 簡化模型
    $collection_rate = max(0.3, min(1.0, $collection_rate));

    $cash = $current_cash;
    $months = ['M+1','M+2','M+3','M+4','M+5','M+6'];
    for ($i = 0; $i < 6; $i++) {
        $rev_this_month = $monthly_rev * pow(1 + $growth_rate, $i);
        $cash_in  = $rev_this_month * $collection_rate;
        $cash_out = $fixed_cost + $ad_monthly + $procurement;
        $net      = $cash_in - $cash_out;
        $cash    += $net;
        $cf_chart[] = [
            'month'    => $months[$i],
            'cash_in'  => round($cash_in / 10000, 1),
            'cash_out' => round($cash_out / 10000, 1),
            'balance'  => round($cash / 10000, 1),
        ];
    }

    $min_cash = min(array_column($cf_chart, 'balance'));
    $cf_result = compact('current_cash','monthly_rev','ar_days','fixed_cost',
                         'ad_monthly','procurement','cf_chart','min_cash');
}
?>
<!DOCTYPE html>
<html lang="zh-TW">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>模組B：現金流預測 - 滴雞精財務系統</title>
    <link rel="stylesheet" href="style.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4/dist/chart.umd.min.js"></script>
</head>
<body>
<div class="wrapper">
    <?php include 'sidebar.php'; ?>

    <div class="main-content">
        <div class="topbar">
            <div class="topbar-title">
                <h2>📈 模組B：財務顧問陪跑與現金流預測</h2>
                <div class="breadcrumb">滴雞精財務系統 / 模組B / 現金流 + LTV + CAC</div>
            </div>
        </div>

        <div class="content">

            <!-- B-1 現金流預測 -->
            <div class="section-title">💸 B-1 現金流預測模型</div>

            <div class="formula-box">
                <div class="f-title">現金流預測公式</div>
                <span class="hl">未來現金</span> = 當前現金 + 應收帳款回收 − 應付帳款支出 − 固定成本 − 採購支出 + 預估銷售現金流
            </div>

            <div class="grid grid-2">
                <!-- 現金流輸入 -->
                <div class="card">
                    <div class="card-header">
                        <div class="card-title">輸入財務參數</div>
                        <div class="card-subtitle">預測未來 6 個月現金走勢</div>
                    </div>
                    <form method="post">
                        <input type="hidden" name="calc_cf" value="1">
                        <div class="form-grid form-grid-2">
                            <div class="form-group">
                                <label class="form-label">目前現金（萬元）</label>
                                <input type="number" name="current_cash" class="form-input"
                                    value="<?= htmlspecialchars($_POST['current_cash'] ?? '500') ?>" step="1" min="0">
                            </div>
                            <div class="form-group">
                                <label class="form-label">月均營收（萬元）</label>
                                <input type="number" name="monthly_rev" class="form-input"
                                    value="<?= htmlspecialchars($_POST['monthly_rev'] ?? '250') ?>" step="1" min="0">
                                <div class="form-hint">年營收 3,000 萬 → 月均 250 萬</div>
                            </div>
                            <div class="form-group">
                                <label class="form-label">回款週期（天）</label>
                                <input type="number" name="ar_days" class="form-input"
                                    value="<?= htmlspecialchars($_POST['ar_days'] ?? '30') ?>" step="1" min="0" max="90">
                                <div class="form-hint">客戶付款天數</div>
                            </div>
                            <div class="form-group">
                                <label class="form-label">固定成本（萬元/月）</label>
                                <input type="number" name="fixed_cost" class="form-input"
                                    value="<?= htmlspecialchars($_POST['fixed_cost'] ?? '60') ?>" step="1" min="0">
                            </div>
                            <div class="form-group">
                                <label class="form-label">廣告費（萬元/月）</label>
                                <input type="number" name="ad_monthly" class="form-input"
                                    value="<?= htmlspecialchars($_POST['ad_monthly'] ?? '25') ?>" step="1" min="0">
                            </div>
                            <div class="form-group">
                                <label class="form-label">採購支出（萬元/月）</label>
                                <input type="number" name="procurement" class="form-input"
                                    value="<?= htmlspecialchars($_POST['procurement'] ?? '80') ?>" step="1" min="0">
                            </div>
                            <div class="form-group" style="grid-column:1/-1">
                                <label class="form-label">預期月成長率（%）</label>
                                <input type="number" name="growth_rate" class="form-input"
                                    value="<?= htmlspecialchars($_POST['growth_rate'] ?? '2') ?>" step="0.1">
                                <div class="form-hint">正數=成長，負數=衰退，0=持平</div>
                            </div>
                        </div>
                        <div style="margin-top:16px">
                            <button type="submit" class="btn btn-primary">📊 產生 6 個月現金流預測</button>
                        </div>
                    </form>
                </div>

                <!-- 現金流圖表 -->
                <div class="card">
                    <div class="card-header">
                        <div class="card-title">現金流走勢圖</div>
                        <div class="card-subtitle">未來 6 個月資金預測</div>
                    </div>
                    <?php if ($cf_result): ?>
                    <div class="chart-wrap" style="height:220px">
                        <canvas id="cfChart"></canvas>
                    </div>
                    <?php if ($cf_result['min_cash'] < 100): ?>
                    <div class="danger-box mt-sm">
                        🚨 <strong>現金預警！</strong>預測期內最低現金僅 <?= number_format($cf_result['min_cash'], 1) ?> 萬元，建議立即評估融資或延後採購。
                    </div>
                    <?php elseif ($cf_result['min_cash'] < 300): ?>
                    <div class="warn-box mt-sm">
                        ⚠️ 最低現金為 <?= number_format($cf_result['min_cash'], 1) ?> 萬元，資金稍偏緊，建議留意現金流動態。
                    </div>
                    <?php else: ?>
                    <div class="success-box mt-sm">
                        ✅ 現金流健康，最低點 <?= number_format($cf_result['min_cash'], 1) ?> 萬元，資金安全。
                    </div>
                    <?php endif; ?>
                    <?php else: ?>
                    <div style="text-align:center;padding:40px 20px;color:#a0aec0">
                        <div style="font-size:48px;margin-bottom:12px">📉</div>
                        <div style="font-size:14px">填入左側參數後按計算<br>即可查看 6 個月現金流走勢圖</div>
                    </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- 現金流明細表 -->
            <?php if ($cf_result && !empty($cf_chart)): ?>
            <div class="card mt-md">
                <div class="card-header">
                    <div class="card-title">未來 6 個月現金流明細</div>
                </div>
                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th>月份</th>
                                <th class="text-right">預計收入（萬）</th>
                                <th class="text-right">預計支出（萬）</th>
                                <th class="text-right">淨現金流（萬）</th>
                                <th class="text-right font-bold">累計現金（萬）</th>
                                <th class="text-center">狀態</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($cf_chart as $row):
                                $net = $row['cash_in'] - $row['cash_out'];
                                $status = $row['balance'] < 100 ? ['badge-red','⚠ 危險'] :
                                         ($row['balance'] < 300 ? ['badge-yellow','注意'] : ['badge-green','健康']);
                            ?>
                            <tr>
                                <td><strong><?= $row['month'] ?></strong></td>
                                <td class="text-right text-green">+<?= number_format($row['cash_in'], 1) ?></td>
                                <td class="text-right text-red">−<?= number_format($row['cash_out'], 1) ?></td>
                                <td class="text-right <?= $net >= 0 ? 'text-green' : 'text-red' ?> font-bold">
                                    <?= $net >= 0 ? '+' : '' ?><?= number_format($net, 1) ?>
                                </td>
                                <td class="text-right font-bold"><?= number_format($row['balance'], 1) ?></td>
                                <td class="text-center"><span class="badge <?= $status[0] ?>"><?= $status[1] ?></span></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
            <?php endif; ?>

            <!-- B-2 LTV 客戶終身價值 -->
            <div class="section-title">👤 B-2 客戶終身價值模型（LTV）</div>

            <div class="formula-box">
                <div class="f-title">LTV 計算公式</div>
                <span class="hl">公式一</span>：LTV = <span class="val">平均訂單金額</span> × <span class="val">年購買次數</span> × <span class="val">留存年數</span> × <span class="val">毛利率</span><br>
                <span class="hl">公式二</span>：LTV = (<span class="val">ARPU</span> × <span class="val">毛利率</span>) ÷ <span class="val">Churn Rate（流失率）</span><br>
                <span class="hl">可容忍 CAC</span> ≤ LTV × 65%（安全係數）
            </div>

            <div class="grid grid-2">
                <!-- LTV 輸入 -->
                <div class="card">
                    <div class="card-header">
                        <div class="card-title">輸入客戶行為數據</div>
                        <div class="card-subtitle">計算客戶終身價值與廣告上限</div>
                    </div>
                    <form method="post">
                        <input type="hidden" name="calc_ltv" value="1">
                        <div class="form-grid form-grid-2">
                            <div class="form-group">
                                <label class="form-label">平均訂單金額（元）</label>
                                <input type="number" name="avg_order" class="form-input"
                                    value="<?= htmlspecialchars($_POST['avg_order'] ?? '2000') ?>" step="1" min="0">
                            </div>
                            <div class="form-group">
                                <label class="form-label">年均購買次數</label>
                                <input type="number" name="freq" class="form-input"
                                    value="<?= htmlspecialchars($_POST['freq'] ?? '3') ?>" step="0.1" min="0">
                            </div>
                            <div class="form-group">
                                <label class="form-label">平均留存年數</label>
                                <input type="number" name="retention" class="form-input"
                                    value="<?= htmlspecialchars($_POST['retention'] ?? '3') ?>" step="0.1" min="0">
                            </div>
                            <div class="form-group">
                                <label class="form-label">毛利率（%）</label>
                                <input type="number" name="margin_pct" class="form-input"
                                    value="<?= htmlspecialchars($_POST['margin_pct'] ?? '38') ?>" step="0.1" min="0" max="100">
                            </div>
                            <div class="form-group">
                                <label class="form-label">年流失率（%）</label>
                                <input type="number" name="churn_rate" class="form-input"
                                    value="<?= htmlspecialchars($_POST['churn_rate'] ?? '33') ?>" step="0.1" min="0" max="100">
                                <div class="form-hint">留存率 67% → 流失率 33%</div>
                            </div>
                            <div class="form-group">
                                <label class="form-label">年廣告總費用（萬元）</label>
                                <input type="number" name="ad_spend" class="form-input"
                                    value="<?= htmlspecialchars($_POST['ad_spend'] ?? '300') ?>" step="1" min="0">
                            </div>
                            <div class="form-group" style="grid-column:1/-1">
                                <label class="form-label">年新增客戶數（人）</label>
                                <input type="number" name="new_customers" class="form-input"
                                    value="<?= htmlspecialchars($_POST['new_customers'] ?? '2500') ?>" step="1" min="0">
                            </div>
                        </div>
                        <div style="margin-top:16px">
                            <button type="submit" class="btn btn-success">👥 計算 LTV 與 CAC</button>
                        </div>
                    </form>
                </div>

                <!-- LTV 結果 -->
                <div class="card">
                    <div class="card-header">
                        <div class="card-title">LTV 計算結果</div>
                    </div>
                    <?php if ($ltv_result): ?>
                    <div style="display:flex;flex-direction:column;gap:12px">

                        <div class="result-panel success">
                            <div class="r-label">客戶終身價值 LTV（公式一）</div>
                            <div class="r-value">NT$ <?= number_format($ltv_result['ltv1']) ?></div>
                            <div class="r-desc">
                                <?= number_format($ltv_result['avg_order']) ?> 元 × <?= $ltv_result['freq'] ?> 次 × <?= $ltv_result['retention'] ?> 年 × <?= round($ltv_result['margin_pct']*100, 1) ?>%
                            </div>
                        </div>

                        <?php if ($ltv_result['ltv2'] > 0): ?>
                        <div class="result-panel info">
                            <div class="r-label">客戶終身價值 LTV（公式二，ARPU/Churn）</div>
                            <div class="r-value">NT$ <?= number_format($ltv_result['ltv2']) ?></div>
                        </div>
                        <?php endif; ?>

                        <?php if ($ltv_result['cac'] > 0): ?>
                        <div class="result-panel <?= $ltv_result['ltv_cac'] >= 3 ? 'success' : 'warning' ?>">
                            <div class="r-label">獲客成本 CAC</div>
                            <div class="r-value">NT$ <?= number_format($ltv_result['cac']) ?></div>
                            <div class="r-desc">
                                廣告費 <?= number_format($ltv_result['ad_spend']/10000) ?> 萬 ÷ <?= number_format($ltv_result['new_customers']) ?> 位新客
                            </div>
                        </div>

                        <div class="result-panel <?= $ltv_result['ltv_status'] ?>">
                            <div class="r-label">LTV / CAC 比率</div>
                            <div class="r-value"><?= number_format($ltv_result['ltv_cac'], 1) ?>x</div>
                            <div class="r-desc"><?= $ltv_result['ltv_msg'] ?></div>
                        </div>
                        <?php endif; ?>

                        <!-- B-3 CAC 決策 -->
                        <div style="background:#fffbeb;border-radius:10px;padding:14px;border:1px solid #f6e05e">
                            <div style="font-size:12px;color:#744210;font-weight:700;text-transform:uppercase;margin-bottom:8px">B-3 廣告投放決策建議</div>
                            <div style="font-size:13px;color:#744210;line-height:1.8">
                                ✦ 可容忍最高 CAC = LTV × 65% = <strong>NT$ <?= number_format($ltv_result['cac_max']) ?></strong><br>
                                ✦ 目前 CAC = NT$ <?= number_format($ltv_result['cac']) ?><br>
                                <?php if ($ltv_result['cac'] <= $ltv_result['cac_max']): ?>
                                ✅ <strong>廣告費用在安全範圍內，可考慮加碼投放。</strong>
                                <?php else: ?>
                                ⚠️ <strong>CAC 已超過安全上限，需優化廣告效率或提升 LTV。</strong>
                                <?php endif; ?>
                            </div>
                        </div>

                        <!-- LTV/CAC 圖 -->
                        <div class="chart-wrap" style="height:120px;margin-top:4px">
                            <canvas id="ltvChart"></canvas>
                        </div>
                    </div>
                    <?php else: ?>
                    <div style="text-align:center;padding:40px 20px;color:#a0aec0">
                        <div style="font-size:48px;margin-bottom:12px">👤</div>
                        <div style="font-size:14px">預設值為文件示範數據<br>點擊計算查看 LTV 分析結果</div>
                    </div>
                    <?php endif; ?>
                </div>
            </div>

        </div>
    </div>
</div>

<script>
<?php if ($cf_result && !empty($cf_chart)): ?>
// 現金流走勢圖
new Chart(document.getElementById('cfChart'), {
    type: 'line',
    data: {
        labels: <?= json_encode(array_column($cf_chart, 'month')) ?>,
        datasets: [
            {
                label: '累計現金（萬）',
                data: <?= json_encode(array_column($cf_chart, 'balance')) ?>,
                borderColor: '#4299e1',
                backgroundColor: 'rgba(66,153,225,0.1)',
                fill: true,
                tension: 0.3,
                pointRadius: 5,
                pointBackgroundColor: '#4299e1'
            },
            {
                label: '月收入（萬）',
                data: <?= json_encode(array_column($cf_chart, 'cash_in')) ?>,
                borderColor: '#48bb78',
                borderDash: [5,4],
                fill: false,
                tension: 0.3,
                pointRadius: 3,
                pointBackgroundColor: '#48bb78'
            },
            {
                label: '月支出（萬）',
                data: <?= json_encode(array_column($cf_chart, 'cash_out')) ?>,
                borderColor: '#fc8181',
                borderDash: [5,4],
                fill: false,
                tension: 0.3,
                pointRadius: 3,
                pointBackgroundColor: '#fc8181'
            }
        ]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: { legend: { position: 'bottom', labels: { font: { size: 11 }, padding: 10, usePointStyle: true } } },
        scales: {
            y: { grid: { color: '#f0f4f8' }, ticks: { callback: v => v + ' 萬' } },
            x: { grid: { display: false } }
        }
    }
});
<?php endif; ?>

<?php if ($ltv_result): ?>
// LTV vs CAC 橫向比較圖
new Chart(document.getElementById('ltvChart'), {
    type: 'bar',
    data: {
        labels: ['LTV（終身毛利）', '可容忍 CAC（65%）', '實際 CAC'],
        datasets: [{
            data: [
                <?= round($ltv_result['ltv_used']) ?>,
                <?= round($ltv_result['cac_max']) ?>,
                <?= round($ltv_result['cac']) ?>
            ],
            backgroundColor: ['#48bb78', '#f6ad55', <?= $ltv_result['cac'] <= $ltv_result['cac_max'] ? "'#4299e1'" : "'#fc8181'" ?>],
            borderRadius: 6, borderWidth: 0
        }]
    },
    options: {
        indexAxis: 'y',
        responsive: true,
        maintainAspectRatio: false,
        plugins: { legend: { display: false }, tooltip: { callbacks: { label: ctx => ` NT$ ${ctx.parsed.x.toLocaleString()}` } } },
        scales: { x: { grid: { color: '#f0f4f8' }, ticks: { callback: v => 'NT$ '+v.toLocaleString() } }, y: { grid: { display: false } } }
    }
});
<?php endif; ?>
</script>
</body>
</html>
