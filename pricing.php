<?php ?>
<!DOCTYPE html>
<html lang="zh-TW">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>服務報價方案 - 滴雞精財務系統</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="wrapper">
    <?php include 'sidebar.php'; ?>

    <div class="main-content">
        <div class="topbar">
            <div class="topbar-title">
                <h2>💼 服務報價方案</h2>
                <div class="breadcrumb">滴雞精財務系統 / 服務方案說明</div>
            </div>
        </div>

        <div class="content">

            <!-- 效益摘要 -->
            <div class="card" style="background:linear-gradient(135deg,#1a365d 0%,#2a4365 100%);color:white;margin-bottom:24px">
                <div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:20px">
                    <div>
                        <div style="font-size:13px;color:#a0c4f1;margin-bottom:6px;font-weight:700;text-transform:uppercase;letter-spacing:1px">為什麼需要這個系統？</div>
                        <div style="font-size:24px;font-weight:800;line-height:1.3;max-width:500px">
                            讓老闆每一次生產、備貨、行銷與通路決策，<br>都有數字依據，而不是憑經驗判斷。
                        </div>
                        <div style="font-size:13px;color:#a0c4f1;margin-top:10px;line-height:1.8">
                            ✦ 年營收 3,000 萬版本，保守估算 405 萬改善空間<br>
                            ✦ 廣告效率優化 75 萬 ｜ 庫存釋放 112 萬 ｜ 停損通路 18 萬 ｜ 避免壓貨 200 萬
                        </div>
                    </div>
                    <div style="text-align:center">
                        <div style="font-size:14px;color:#a0c4f1;margin-bottom:4px">保守估算改善空間</div>
                        <div style="font-size:56px;font-weight:900;color:#68d391;line-height:1">405萬</div>
                        <div style="font-size:13px;color:#a0c4f1">年度（3,000萬版本）</div>
                    </div>
                </div>
            </div>

            <!-- 三大方案 -->
            <div class="section-title">📋 服務方案選擇</div>

            <div class="pricing-grid">
                <!-- 方案A -->
                <div class="pricing-card">
                    <div class="pricing-plan-tag">方案 A</div>
                    <div class="pricing-name">模型A</div>
                    <div class="pricing-desc">損益視覺化戰情室，讓你每天打開系統就知道每個通路真實的獲利狀況。</div>
                    <div style="margin-bottom:16px">
                        <div style="font-size:12px;color:#718096;margin-bottom:4px;font-weight:600">一次性建置費</div>
                        <div class="pricing-price">NT$ 9 萬</div>
                        <div style="height:1px;background:#e2e8f0;margin:12px 0"></div>
                        <div style="font-size:12px;color:#718096;margin-bottom:4px;font-weight:600">年度維運費</div>
                        <div style="font-size:22px;font-weight:700;color:#4a5568">NT$ 2 萬 / 年</div>
                    </div>
                    <ul class="pricing-features">
                        <li>數據自動整合機制（A-1）</li>
                        <li>多維度損益分析（A-2）</li>
                        <li>真實毛利計算模型（A-3）</li>
                        <li>通路別毛利排行榜</li>
                        <li>損益平衡點（BEP）分析</li>
                    </ul>
                    <div style="background:#f7fafc;border-radius:8px;padding:12px;font-size:13px;color:#718096;line-height:1.6">
                        💡 適合：想先了解各通路真實獲利，建立數字化基礎的品牌。
                    </div>
                </div>

                <!-- 方案B（推薦） -->
                <div class="pricing-card featured" style="position:relative">
                    <div class="pricing-badge-tag">⭐ 最多人選擇</div>
                    <div class="pricing-plan-tag" style="color:#4299e1">方案 B</div>
                    <div class="pricing-name">模型A + 模型B</div>
                    <div class="pricing-desc">損益戰情室 ＋ 財務顧問陪跑與現金流預測，每週一次會議深度解讀數字。</div>
                    <div style="margin-bottom:16px">
                        <div style="font-size:12px;color:#718096;margin-bottom:4px;font-weight:600">半年約</div>
                        <div style="font-size:14px;color:#2d3748;font-weight:700">NT$ 3萬/月 陪跑費</div>
                        <div style="font-size:13px;color:#718096">+ 一次性建置費 NT$ 3萬</div>
                        <div style="font-size:13px;color:#718096">+ 年維運費 NT$ 2萬/年</div>
                        <div style="height:1px;background:#e2e8f0;margin:12px 0"></div>
                        <div style="font-size:12px;color:#718096;margin-bottom:4px;font-weight:600">一年約（最超值）</div>
                        <div class="pricing-price">NT$ 3 萬 / 月</div>
                        <div style="font-size:13px;color:#38a169;font-weight:600">✓ 一次性建置費 0 元 ｜維運費 0 元/年</div>
                        <div style="font-size:11px;color:#718096;margin-top:2px">以上費用皆為一次給付</div>
                    </div>
                    <ul class="pricing-features">
                        <li>包含方案A 全部功能</li>
                        <li>現金流預測模型（B-1）</li>
                        <li>LTV 客戶終身價值（B-2）</li>
                        <li>廣告投放決策模型（B-3）</li>
                        <li>每週一次決策會議</li>
                        <li>一年約建置費全免</li>
                    </ul>
                    <div style="background:#ebf8ff;border-radius:8px;padding:12px;font-size:13px;color:#2c5282;line-height:1.6">
                        💡 適合：想全面掌握財務狀況、預防缺錢風險、提升廣告效率的成長型品牌。
                    </div>
                </div>

                <!-- 方案C -->
                <div class="pricing-card">
                    <div class="pricing-plan-tag">方案 C</div>
                    <div class="pricing-name">模型A + B + C</div>
                    <div class="pricing-desc">全模組整合方案，加入庫存與訂購預測引擎，全面優化整體營運效率。</div>
                    <div style="margin-bottom:16px">
                        <div style="font-size:12px;color:#718096;margin-bottom:4px;font-weight:600">一年約</div>
                        <div class="pricing-price">方案B</div>
                        <div style="font-size:15px;font-weight:700;color:#2d3748;margin-top:4px">
                            + 總營收 <span style="color:#c05621">千分之 1–3</span>
                        </div>
                        <div style="font-size:12px;color:#718096;margin-top:4px">
                            年營收 3,000萬 → 約 3–9 萬/年（獨立報價）
                        </div>
                        <div style="font-size:11px;color:#718096;margin-top:8px">
                            ※ 含財務顧問陪跑 ＋ 每週會議
                        </div>
                    </div>
                    <ul class="pricing-features">
                        <li>包含方案B 全部功能</li>
                        <li>EOQ 經濟訂購量（C-1）</li>
                        <li>安全庫存與斷貨預警（C-2）</li>
                        <li>庫存健康評分面板（C-3）</li>
                        <li>銷量預測與備貨建議（C-4）</li>
                        <li>每週一次深度決策會議</li>
                    </ul>
                    <div style="background:#fffbeb;border-radius:8px;padding:12px;font-size:13px;color:#744210;line-height:1.6">
                        💡 適合：年營收千萬以上、庫存管理複雜、希望全面數位化決策的品牌。
                    </div>
                </div>
            </div>

            <!-- 方案比較表 -->
            <div class="section-title">📊 方案功能比較一覽</div>
            <div class="card">
                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th>功能項目</th>
                                <th class="text-center">方案A</th>
                                <th class="text-center" style="color:#4299e1">方案B</th>
                                <th class="text-center">方案C</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $features = [
                                ['數據自動整合機制（A-1）',       true,  true,  true],
                                ['多維度損益分析（A-2）',         true,  true,  true],
                                ['真實毛利計算模型（A-3）',       true,  true,  true],
                                ['通路毛利排行榜',                true,  true,  true],
                                ['損益平衡點（BEP）分析',        true,  true,  true],
                                ['現金流預測模型（B-1）',         false, true,  true],
                                ['LTV 客戶終身價值（B-2）',       false, true,  true],
                                ['廣告投放決策模型（B-3）',       false, true,  true],
                                ['每週決策會議',                  false, true,  true],
                                ['EOQ 經濟訂購量（C-1）',         false, false, true],
                                ['安全庫存與斷貨預警（C-2）',     false, false, true],
                                ['庫存健康評分面板（C-3）',       false, false, true],
                                ['銷量預測與備貨建議（C-4）',     false, false, true],
                            ];
                            foreach ($features as [$name, $a, $b, $c]): ?>
                            <tr>
                                <td><?= $name ?></td>
                                <td class="text-center"><?= $a ? '<span style="color:#38a169;font-size:18px">✓</span>' : '<span style="color:#e2e8f0;font-size:16px">—</span>' ?></td>
                                <td class="text-center" style="background:#f7fcff"><?= $b ? '<span style="color:#4299e1;font-size:18px">✓</span>' : '<span style="color:#e2e8f0;font-size:16px">—</span>' ?></td>
                                <td class="text-center"><?= $c ? '<span style="color:#38a169;font-size:18px">✓</span>' : '<span style="color:#e2e8f0;font-size:16px">—</span>' ?></td>
                            </tr>
                            <?php endforeach; ?>
                            <tr style="background:#f7fafc;font-weight:700">
                                <td>一次性建置費</td>
                                <td class="text-center">NT$ 9 萬</td>
                                <td class="text-center" style="background:#f7fcff">NT$ 3 萬（半年）<br><span style="color:#38a169;font-size:12px">NT$ 0（一年約）</span></td>
                                <td class="text-center">獨立報價</td>
                            </tr>
                            <tr style="background:#f7fafc;font-weight:700">
                                <td>月費 / 陪跑費</td>
                                <td class="text-center text-gray">—</td>
                                <td class="text-center" style="background:#f7fcff;color:#2b6cb0">NT$ 3 萬 / 月</td>
                                <td class="text-center" style="color:#2b6cb0">NT$ 3萬+<br><span style="font-size:12px">（依方案B+千分之1–3）</span></td>
                            </tr>
                            <tr style="background:#f7fafc;font-weight:700">
                                <td>年維運費</td>
                                <td class="text-center">NT$ 2 萬 / 年</td>
                                <td class="text-center" style="background:#f7fcff">NT$ 2萬（半年）<br><span style="color:#38a169;font-size:12px">NT$ 0（一年約）</span></td>
                                <td class="text-center text-gray">含於月費中</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <div class="info-box mt-sm">
                    📌 <strong>費用說明：</strong>以上費用皆為一次給付。方案B 一年約時，建置費與維運費全免，是最具 CP 值的選擇。
                </div>
            </div>

            <!-- ROI 試算 -->
            <div class="section-title">💰 投資報酬率（ROI）試算</div>
            <div class="grid grid-2">
                <div class="card">
                    <div class="card-header">
                        <div class="card-title">方案B 一年約 ROI 試算</div>
                        <div class="card-subtitle">以年營收 3,000 萬為例</div>
                    </div>
                    <div style="display:flex;flex-direction:column;gap:10px">
                        <div style="display:flex;justify-content:space-between;padding:10px 0;border-bottom:1px solid #f0f4f8;font-size:14px">
                            <span>年度費用（3萬×12個月）</span>
                            <span class="font-bold text-red">−NT$ 36 萬</span>
                        </div>
                        <div style="display:flex;justify-content:space-between;padding:10px 0;border-bottom:1px solid #f0f4f8;font-size:14px">
                            <span>廣告效率提升（估）</span>
                            <span class="font-bold text-green">+NT$ 75 萬</span>
                        </div>
                        <div style="display:flex;justify-content:space-between;padding:10px 0;border-bottom:1px solid #f0f4f8;font-size:14px">
                            <span>停止虧損通路（估）</span>
                            <span class="font-bold text-green">+NT$ 18 萬</span>
                        </div>
                        <div style="display:flex;justify-content:space-between;padding:10px 0;border-bottom:1px solid #f0f4f8;font-size:14px">
                            <span>庫存釋放現金（估）</span>
                            <span class="font-bold text-green">+NT$ 112 萬</span>
                        </div>
                        <div style="background:#f0fff4;border-radius:8px;padding:14px;margin-top:4px">
                            <div style="font-size:12px;color:#276749;font-weight:700;margin-bottom:6px">淨效益（保守估算）</div>
                            <div style="font-size:36px;font-weight:900;color:#276749">+NT$ 169 萬</div>
                            <div style="font-size:13px;color:#718096;margin-top:4px">ROI ≈ <strong style="color:#276749">469%</strong>（投入 36 萬，保守回收 205 萬）</div>
                        </div>
                    </div>
                </div>
                <div class="card">
                    <div class="card-header">
                        <div class="card-title">方案C 一年約 ROI 試算</div>
                        <div class="card-subtitle">加入庫存模組後的完整效益</div>
                    </div>
                    <div style="display:flex;flex-direction:column;gap:10px">
                        <div style="display:flex;justify-content:space-between;padding:10px 0;border-bottom:1px solid #f0f4f8;font-size:14px">
                            <span>年度費用（方案B + 千分之2）</span>
                            <span class="font-bold text-red">−NT$ 96 萬</span>
                        </div>
                        <div style="display:flex;justify-content:space-between;padding:10px 0;border-bottom:1px solid #f0f4f8;font-size:14px">
                            <span>方案B 效益（同上）</span>
                            <span class="font-bold text-green">+NT$ 205 萬</span>
                        </div>
                        <div style="display:flex;justify-content:space-between;padding:10px 0;border-bottom:1px solid #f0f4f8;font-size:14px">
                            <span>EOQ 節省批次成本（估）</span>
                            <span class="font-bold text-green">+NT$ 60 萬</span>
                        </div>
                        <div style="display:flex;justify-content:space-between;padding:10px 0;border-bottom:1px solid #f0f4f8;font-size:14px">
                            <span>避免錯誤壓貨損失（估）</span>
                            <span class="font-bold text-green">避免 200 萬風險</span>
                        </div>
                        <div style="background:#f0fff4;border-radius:8px;padding:14px;margin-top:4px">
                            <div style="font-size:12px;color:#276749;font-weight:700;margin-bottom:6px">淨效益（保守估算）</div>
                            <div style="font-size:36px;font-weight:900;color:#276749">+NT$ 169 萬+</div>
                            <div style="font-size:13px;color:#718096;margin-top:4px">加上避免壓貨風險，整體效益可達 <strong style="color:#276749">369 萬</strong> 以上</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- CTA -->
            <div class="card mt-md" style="background:linear-gradient(135deg,#ebf8ff,#f0fff4);border:2px solid #bee3f8;text-align:center;padding:36px">
                <div style="font-size:20px;font-weight:800;margin-bottom:10px">準備好讓數字驅動每一個決策了嗎？</div>
                <div style="font-size:14px;color:#718096;margin-bottom:24px;line-height:1.8">
                    不論您選擇哪個方案，第一步都是從了解自己的數字開始。<br>
                    立即使用上方三大模組，進行免費初步試算。
                </div>
                <div style="display:flex;gap:12px;justify-content:center;flex-wrap:wrap">
                    <a href="module_a.php" class="btn btn-primary">💰 試用模組A：損益分析</a>
                    <a href="module_b.php" class="btn btn-success">📈 試用模組B：現金流預測</a>
                    <a href="module_c.php" class="btn btn-orange">📦 試用模組C：庫存計算</a>
                </div>
            </div>

        </div>
    </div>
</div>
</body>
</html>
