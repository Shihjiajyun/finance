<?php
$currentPage = basename($_SERVER['PHP_SELF']);
?>
<aside class="sidebar">
    <div class="sidebar-brand">
        <h1>🐔 滴雞精財務系統</h1>
        <p>經營決策支援平台 v1.0</p>
    </div>
    <nav>
        <ul class="nav-list">
            <li class="nav-section">主要功能</li>
            <li>
                <a href="index.php" class="<?= ($currentPage === 'index.php') ? 'active' : '' ?>">
                    <span class="icon">📊</span> 總覽儀表板
                </a>
            </li>
            <li class="nav-section">三大模組</li>
            <li>
                <a href="module_a.php" class="<?= ($currentPage === 'module_a.php') ? 'active' : '' ?>">
                    <span class="icon">💰</span> 模組A：損益戰情室
                </a>
            </li>
            <li>
                <a href="module_b.php" class="<?= ($currentPage === 'module_b.php') ? 'active' : '' ?>">
                    <span class="icon">📈</span> 模組B：現金流預測
                </a>
            </li>
            <li>
                <a href="module_c.php" class="<?= ($currentPage === 'module_c.php') ? 'active' : '' ?>">
                    <span class="icon">📦</span> 模組C：庫存預測引擎
                </a>
            </li>
            <li class="nav-section">其他</li>
            <li>
                <a href="pricing.php" class="<?= ($currentPage === 'pricing.php') ? 'active' : '' ?>">
                    <span class="icon">💼</span> 服務報價方案
                </a>
            </li>
        </ul>
    </nav>
    <div class="sidebar-footer">
        © 2024 滴雞精財務管理系統<br>
        數字僅供決策參考
    </div>
</aside>
