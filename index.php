<?php
// ── 示範資料（來自文件：年營收 3,000 萬版本）──
$annual_revenue   = 30000000;   // 3,000 萬
$avg_price        = 2000;       // 2,000 元/盒
$annual_units     = 15000;      // 15,000 盒
$gross_margin     = 0.38;       // 38%
$ad_spend         = 3000000;    // 300 萬
$avg_inventory    = 7500000;    // 750 萬
$repurchase_rate  = 0.50;       // 50%
$annual_purchases = 3;          // 次/年
$retention_years  = 3;          // 年

// ── 計算 ──
$gross_profit        = $annual_revenue * $gross_margin;              // 1,140 萬
$cogs                = $annual_revenue * (1 - $gross_margin);       // 1,860 萬
$ltv                 = $avg_price * $annual_purchases * $retention_years * $gross_margin; // 6,840
$new_cust_revenue    = $annual_revenue * 0.5;                       // 1,500 萬
$new_customers       = $new_cust_revenue / ($avg_price * $annual_purchases); // 2,500
$cac                 = $ad_spend / $new_customers;                  // 1,200
$ltv_cac             = $ltv / $cac;                                 // 5.7
$inv_turnover        = $cogs / $avg_inventory;                      // 2.48
$inv_days            = 365 / $inv_turnover;                         // 147
?>
<!DOCTYPE html>
<html lang="zh-TW">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>總覽儀表板 - 滴雞精財務系統</title>
    <link rel="stylesheet" href="style.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4/dist/chart.umd.min.js"></script>
</head>
<body>
<div class="wrapper">
    <?php include 'sidebar.php'; ?>

    <div class="main-content">
        <!-- 頂部列 -->
        <div class="topbar">
            <div class="topbar-title">
                <h2>📊 總覽儀表板</h2>
                <div class="breadcrumb">滴雞精財務系統 / 總覽</div>
            </div>
            <div class="topbar-right">
                <span class="update-badge">示範資料：年營收 3,000 萬版本</span>
                <span class="badge badge-green">● 系統正常</span>
            </div>
        </div>

        <div class="content">

            <!-- KPI 卡片 -->
            <div class="kpi-grid">
                <div class="kpi-card blue">
                    <div class="kpi-icon">💵</div>
                    <div class="kpi-label">年營收</div>
                    <div class="kpi-value">3,000<span class="kpi-unit"> 萬</span></div>
                    <div class="kpi-change neutral">年銷售 <?= number_format($annual_units) ?> 盒 ／ 均價 <?= number_format($avg_price) ?> 元</div>
                </div>
                <div class="kpi-card green">
                    <div class="kpi-icon">📊</div>
                    <div class="kpi-label">毛利率</div>
                    <div class="kpi-value">38<span class="kpi-unit"> %</span></div>
                    <div class="kpi-change up">↑ 毛利 <?= number_format($gross_profit/10000) ?> 萬元</div>
                </div>
                <div class="kpi-card orange">
                    <div class="kpi-icon">📦</div>
                    <div class="kpi-label">庫存天數</div>
                    <div class="kpi-value"><?= round($inv_days) ?><span class="kpi-unit"> 天</span></div>
                    <div class="kpi-change down">↓ 建議優化至 120 天以下</div>
                </div>
                <div class="kpi-card purple">
                    <div class="kpi-icon">👥</div>
                    <div class="kpi-label">LTV / CAC 比率</div>
                    <div class="kpi-value"><?= number_format($ltv_cac, 1) ?><span class="kpi-unit"> 倍</span></div>
                    <div class="kpi-change up">↑ 廣告投資效益健康</div>
                </div>
            </div>

            <!-- 三大模組快速入口 -->
            <div class="module-cards">
                <a href="module_a.php" class="module-card a">
                    <div class="mc-tag">模組 A</div>
                    <h3>損益視覺化戰情室</h3>
                    <p>每天打開就知道錢流向哪裡，哪個通路真的賺錢、哪個只是表面業績好看。</p>
                    <ul class="mc-features">
                        <li>多維度損益分析</li>
                        <li>真實毛利計算模型</li>
                        <li>通路獲利排行榜</li>
                        <li>損益平衡點（BEP）預測</li>
                    </ul>
                </a>
                <a href="module_b.php" class="module-card b">
                    <div class="mc-tag">模組 B</div>
                    <h3>財務顧問陪跑與現金流</h3>
                    <p>提前告訴你三個月後會不會缺錢，廣告該不該加碼，客戶一輩子能貢獻多少毛利。</p>
                    <ul class="mc-features">
                        <li>6 個月現金流預測圖</li>
                        <li>LTV 客戶終身價值計算</li>
                        <li>CAC 廣告投放決策模型</li>
                        <li>現金最低點預警</li>
                    </ul>
                </a>
                <a href="module_c.php" class="module-card c">
                    <div class="mc-tag">模組 C</div>
                    <h3>庫存與訂購預測引擎</h3>
                    <p>算出一次到底做多少最省錢，避免庫存吃掉現金流，提前預警斷貨與滯銷。</p>
                    <ul class="mc-features">
                        <li>EOQ 經濟訂購量計算</li>
                        <li>安全庫存與斷貨預警</li>
                        <li>庫存健康燈號面板</li>
                        <li>銷量預測與備貨建議</li>
                    </ul>
                </a>
            </div>

            <!-- 主要分析圖表 -->
            <div class="grid grid-2">

                <!-- 通路真實毛利排行 -->
                <div class="card">
                    <div class="card-header">
                        <div>
                            <div class="card-title">💹 通路真實毛利排行榜</div>
                            <div class="card-subtitle">扣除通路抽成、廣告費、物流、折扣後之淨利</div>
                        </div>
                    </div>
                    <div class="table-wrap">
                        <table>
                            <thead>
                                <tr>
                                    <th>通路</th>
                                    <th class="text-right">營收</th>
                                    <th class="text-right">表面毛利</th>
                                    <th class="text-right">真實毛利</th>
                                    <th class="text-center">狀態</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td><strong>官網直售</strong></td>
                                    <td class="text-right">1,200 萬</td>
                                    <td class="text-right">456 萬</td>
                                    <td class="text-right font-bold text-green">+285 萬</td>
                                    <td class="text-center"><span class="badge badge-green">優質</span></td>
                                </tr>
                                <tr>
                                    <td><strong>經銷商</strong></td>
                                    <td class="text-right">900 萬</td>
                                    <td class="text-right">342 萬</td>
                                    <td class="text-right font-bold text-green">+156 萬</td>
                                    <td class="text-center"><span class="badge badge-blue">良好</span></td>
                                </tr>
                                <tr>
                                    <td><strong>團購平台</strong></td>
                                    <td class="text-right">900 萬</td>
                                    <td class="text-right">342 萬</td>
                                    <td class="text-right font-bold text-red">−18 萬</td>
                                    <td class="text-center"><span class="badge badge-red">⚠ 虧損</span></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <div class="warn-box mt-sm">
                        ⚠️ <strong>關鍵發現：</strong>團購通路年營收 900 萬，看似業績亮眼，實際扣除抽成25%、折扣10%、物流5%後，正在虧損 18 萬！
                    </div>
                </div>

                <!-- 成本結構圓餅圖 -->
                <div class="card">
                    <div class="card-header">
                        <div>
                            <div class="card-title">📉 年營收成本結構</div>
                            <div class="card-subtitle">3,000 萬營收的資金流向分析</div>
                        </div>
                    </div>
                    <div class="chart-wrap" style="height:220px">
                        <canvas id="costChart"></canvas>
                    </div>
                </div>
            </div>

            <!-- LTV/CAC 與 優化效益 -->
            <div class="grid grid-2 mt-md">

                <!-- LTV vs CAC -->
                <div class="card">
                    <div class="card-header">
                        <div>
                            <div class="card-title">👥 LTV vs CAC 廣告效益分析</div>
                            <div class="card-subtitle">客戶終身價值 vs 獲客成本</div>
                        </div>
                    </div>
                    <div style="display:flex;gap:20px;align-items:center;flex-wrap:wrap;margin-bottom:16px">
                        <div style="flex:1;min-width:130px;text-align:center;padding:16px;background:#f0fff4;border-radius:10px">
                            <div style="font-size:11px;color:#718096;font-weight:700;text-transform:uppercase;margin-bottom:6px">客戶終身價值 LTV</div>
                            <div style="font-size:30px;font-weight:800;color:#276749">$<?= number_format($ltv) ?></div>
                            <div style="font-size:11px;color:#718096;margin-top:4px">一個客人帶來的終身毛利</div>
                        </div>
                        <div style="font-size:22px;color:#a0aec0;font-weight:300">÷</div>
                        <div style="flex:1;min-width:130px;text-align:center;padding:16px;background:#ebf8ff;border-radius:10px">
                            <div style="font-size:11px;color:#718096;font-weight:700;text-transform:uppercase;margin-bottom:6px">獲客成本 CAC</div>
                            <div style="font-size:30px;font-weight:800;color:#2b6cb0">$<?= number_format($cac) ?></div>
                            <div style="font-size:11px;color:#718096;margin-top:4px">廣告花費 ÷ 新客數</div>
                        </div>
                        <div style="font-size:22px;color:#a0aec0;font-weight:300">=</div>
                        <div style="flex:1;min-width:130px;text-align:center;padding:16px;background:#f0fff4;border-radius:10px;border:2px solid #9ae6b4">
                            <div style="font-size:11px;color:#718096;font-weight:700;text-transform:uppercase;margin-bottom:6px">LTV / CAC 比率</div>
                            <div style="font-size:30px;font-weight:800;color:#276749"><?= number_format($ltv_cac,1) ?>x</div>
                            <div style="font-size:11px;color:#38a169;margin-top:4px;font-weight:700">✓ 健康（建議 > 3x）</div>
                        </div>
                    </div>
                    <div class="success-box">
                        💡 目前廣告效益非常健康。若廣告效率下降 20%，CAC 將升至 1,500 元，每年多損失 <strong>75 萬毛利</strong>。
                    </div>
                </div>

                <!-- 優化效益估算 -->
                <div class="card">
                    <div class="card-header">
                        <div>
                            <div class="card-title">🚀 系統導入效益估算</div>
                            <div class="card-subtitle">保守估算年度改善空間</div>
                        </div>
                    </div>
                    <div style="display:flex;flex-direction:column;gap:14px">
                        <?php
                        $items = [
                            ['廣告效率優化',   '提升 ROAS，避免無效曝光浪費',  '75 萬',   19, 'green'],
                            ['庫存資金釋放',   '優化庫存 15%，釋放積壓現金',    '112 萬',  28, 'green'],
                            ['停止虧損通路',   '修正錯判通路毛利，立即止損',    '18 萬',   5,  'orange'],
                            ['避免錯誤壓貨',   'EOQ 最佳批次，降低效期風險',    '200 萬+', 50, 'blue'],
                        ];
                        foreach ($items as $item): ?>
                        <div>
                            <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:5px">
                                <div>
                                    <span style="font-size:14px;font-weight:600"><?= $item[0] ?></span>
                                    <span style="font-size:12px;color:#718096;margin-left:8px"><?= $item[1] ?></span>
                                </div>
                                <span style="font-size:15px;font-weight:700;color:#276749">+<?= $item[2] ?></span>
                            </div>
                            <div class="progress-track">
                                <div class="progress-fill <?= $item[4] ?>" style="width:<?= $item[3] ?>%"></div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                        <div style="background:#f0fff4;border-radius:10px;padding:16px;text-align:center;margin-top:4px;border:2px solid #9ae6b4">
                            <div style="font-size:12px;color:#276749;font-weight:700;text-transform:uppercase;letter-spacing:1px">保守估算總改善空間</div>
                            <div style="font-size:42px;font-weight:800;color:#276749;line-height:1.1">405 萬</div>
                            <div style="font-size:12px;color:#718096;margin-top:4px">（年營收 3,000 萬版本）</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- 庫存周轉率分析 -->
            <div class="card mt-md">
                <div class="card-header">
                    <div>
                        <div class="card-title">📦 庫存健康概覽</div>
                        <div class="card-subtitle">當前庫存效率分析</div>
                    </div>
                    <a href="module_c.php" class="btn btn-outline" style="font-size:13px;padding:7px 14px">詳細分析 →</a>
                </div>
                <div class="grid grid-3">
                    <div style="text-align:center;padding:20px;background:#f7fafc;border-radius:10px">
                        <div style="font-size:12px;color:#718096;font-weight:600;text-transform:uppercase;margin-bottom:8px">庫存周轉率</div>
                        <div style="font-size:32px;font-weight:800;color:#2d3748"><?= number_format($inv_turnover,2) ?></div>
                        <div style="font-size:12px;color:#718096;margin-top:4px">次 / 年</div>
                        <div style="margin-top:10px"><span class="badge badge-yellow">偏低（建議 > 4x）</span></div>
                    </div>
                    <div style="text-align:center;padding:20px;background:#f7fafc;border-radius:10px">
                        <div style="font-size:12px;color:#718096;font-weight:600;text-transform:uppercase;margin-bottom:8px">庫存天數</div>
                        <div style="font-size:32px;font-weight:800;color:#c05621"><?= round($inv_days) ?></div>
                        <div style="font-size:12px;color:#718096;margin-top:4px">天（平均壓貨 ~5 個月）</div>
                        <div style="margin-top:10px"><span class="badge badge-red">過高（建議 < 120 天）</span></div>
                    </div>
                    <div style="text-align:center;padding:20px;background:#f7fafc;border-radius:10px">
                        <div style="font-size:12px;color:#718096;font-weight:600;text-transform:uppercase;margin-bottom:8px">庫存資金占用</div>
                        <div style="font-size:32px;font-weight:800;color:#2d3748">750<span style="font-size:16px;font-weight:400;color:#718096"> 萬</span></div>
                        <div style="font-size:12px;color:#718096;margin-top:4px">優化 15% 可釋放 112 萬現金</div>
                        <div style="margin-top:10px"><span class="badge badge-yellow">可優化</span></div>
                    </div>
                </div>
                <div class="warn-box mt-sm">
                    ⚠️ <strong>庫存天數達 147 天，平均壓貨接近 5 個月。</strong>建議透過 EOQ 模型優化生產批次，釋放積壓資金。
                </div>
            </div>

        </div><!-- /content -->
    </div><!-- /main-content -->
</div><!-- /wrapper -->

<script>
// ── 成本結構圓餅圖 ──
new Chart(document.getElementById('costChart'), {
    type: 'doughnut',
    data: {
        labels: ['毛利 38%', '原料成本', '加工/包裝', '廣告費', '物流/通路', '其他費用'],
        datasets: [{
            data: [1140, 930, 480, 300, 180, 150],  // 單位：萬
            backgroundColor: ['#48bb78','#fc8181','#f6ad55','#63b3ed','#a0aec0','#e2e8f0'],
            borderWidth: 2,
            borderColor: '#fff'
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: {
                position: 'right',
                labels: { font: { size: 12, family: 'Microsoft JhengHei' }, padding: 14, usePointStyle: true }
            },
            tooltip: {
                callbacks: {
                    label: ctx => ` ${ctx.label}：${ctx.parsed} 萬元`
                }
            }
        },
        cutout: '60%'
    }
});
</script>
</body>
</html>
