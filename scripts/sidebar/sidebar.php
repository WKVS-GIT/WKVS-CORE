<?php
/**
 * Shared Sidebar Navigation
 * 
 * Include this file after <body> on any intern page.
 * Set $currentPage before including, e.g.:
 *   $currentPage = 'trainer';
 *   require $baseDir . '/../scripts/sidebar/sidebar.php';
 */

$isWKL = $_SESSION['access_granted_wk_leitung'] ?? false;
$isTrainer = $_SESSION['access_granted_trainer'] ?? false;
$isKampfrichter = $_SESSION['access_granted_kampfrichter'] ?? false;

if (!isset($currentPage)) $currentPage = '';

if (isset($_POST['abmelden'])) {

    if (session_status() === PHP_SESSION_ACTIVE) {
        $_SESSION = array();
        session_destroy();
    }

    header("Location: " . $_SERVER['PHP_SELF']);
    exit;
}

// SVG Icons (stroke-based, 24x24 viewBox)
$icons = [
    'trainer' => '<svg viewBox="0 0 24 24"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>',
    'kampfrichter' => '<svg viewBox="0 0 24 24"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>',
    'rechnungen' => '<svg viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/><polyline points="10 9 9 9 8 9"/></svg>',
    'logindata' => '<svg viewBox="0 0 24 24"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>',
    'displaycontrol' => '<svg viewBox="0 0 24 24"><rect x="2" y="3" width="20" height="14" rx="2" ry="2"/><line x1="8" y1="21" x2="16" y2="21"/><line x1="12" y1="17" x2="12" y2="21"/></svg>',
    //'kalender' => '<svg viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>',
    'rankLive' => '<svg viewBox="0 0 24 24"><path d="M12 4h6a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h6"/><line x1="9" y1="9" x2="15" y2="9"/><line x1="9" y1="13" x2="15" y2="13"/><line x1="9" y1="17" x2="15" y2="17"/></svg>',
    'wettkaempfe' => '<svg viewBox="0 0 24 24"><path d="M12 4h6a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h6"/><line x1="9" y1="9" x2="15" y2="9"/><line x1="9" y1="13" x2="15" y2="13"/><line x1="9" y1="17" x2="15" y2="17"/></svg>',
    'riegeneinteilung' => '<svg viewBox="0 0 24 24"><path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2"/><rect x="8" y="2" width="8" height="4" rx="1" ry="1"/><line x1="9" y1="12" x2="15" y2="12"/><line x1="9" y1="16" x2="15" y2="16"/></svg>',
    'einstellungen' => '<svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="3"></circle><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1 0 2.83 2 2 0 0 1-2.83 0l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-2 2 2 2 0 0 1-2-2v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83 0 2 2 0 0 1 0-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1-2-2 2 2 0 0 1 2-2h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 0-2.83 2 2 0 0 1 2.83 0l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 2-2 2 2 0 0 1 2 2v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 0 2 2 0 0 1 0 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 2 2 2 2 0 0 1-2 2h-.09a1.65 1.65 0 0 0-1.51 1z"></path></svg>',
];

if (isset($mysqli) && isset($db_tabelle_intern_benutzende)) {

    if ($currentPage === 'kampfrichter' && checkIfUserHasSessionId('kampfrichter')):
        $userDispId = intval($_SESSION['user_id_kampfrichter']);
    elseif ($currentPage === 'kampfrichter' && checkIfUserHasSessionId('trainer')):
        $userDispId = intval($_SESSION['user_id_trainer']);
    elseif ($isWKL && checkIfUserHasSessionId('wk_leitung')):
        $userDispId = intval($_SESSION['user_id_wk_leitung']);
    endif;

    $sql = "SELECT `username`, `freigabe` FROM $db_tabelle_intern_benutzende WHERE id = ?";
    $stmt = $mysqli->prepare($sql);
    
    $stmt->bind_param('i', $userDispId);
    $stmt->execute();

    $stmt->bind_result($usernameDB, $freigabenDB);
    $stmt->fetch();

    $username = $usernameDB ?? '';

    $decoded = json_decode($freigabenDB, true);
    $freigabenSidebar = is_array($decoded) ? $decoded : [];

    $stmt->close();
}

$links = [];

$renderMenu = true;

// Trainer & Kampfrichter are visible to their own role + WKL
if ($isTrainer || $isWKL) {
    $links[] = ['key' => 'trainer', 'label' => 'Trainer', 'url' => '/intern/trainer', 'freigaben' => true];
}
if ($isKampfrichter || $isWKL) {
    $links[] = ['key' => 'kampfrichter', 'label' => 'Kampfrichter', 'url' => '/intern/kampfrichter', 'freigaben' => true];
}

// WKL-only pages
if ($isWKL) {
    $links[] = ['key' => 'rechnungen', 'label' => 'Rechnungen', 'url' => '/intern/wk-leitung/rechnungen', 'freigaben' => false];
    $links[] = ['key' => 'logindata', 'label' => 'Benutzerverwaltung', 'url' => '/intern/wk-leitung/logindata', 'freigaben' => false];
    $links[] = ['key' => 'displaycontrol', 'label' => 'Displaycontrol', 'url' => '/intern/wk-leitung/displaycontrol', 'freigaben' => false];
    //$links[] = ['key' => 'kalender', 'label' => 'Kalender', 'url' => '/intern/wk-leitung/kalender'];
    $links[] = ['key' => 'rankLive', 'label' => 'Rank Live', 'url' => '/intern/wk-leitung/rank-live', 'freigaben' => false];
    $links[] = ['key' => 'riegeneinteilung', 'label' => 'Riegeneinteilung', 'url' => '/intern/wk-leitung/riegeneinteilung', 'freigaben' => false];
    $links[] = ['key' => 'einstellungen', 'label' => 'Einstellungen', 'url' => '/intern/wk-leitung/einstellungen', 'freigaben' => false];
    $links[] = ['key' => 'wettkaempfe', 'label' => 'Wettkämpfe', 'url' => '/intern/wk-leitung/wettkaempfe', 'freigaben' => false];
}

function checkIfUserHasSessionId($type) : bool {
    if (isset($_SESSION['user_id_'.$type]) && intval(['user_id_'.$type]) > 0) { return true; }
    else { return false; }
}

// if (!isset($indexedNotenNames)) { $indexedNotenNames = []; }

function sidebarRender(string $mode) {
    global $isWKL, $isTrainer, $isKampfrichter, $links, $currentPage, $icons, $renderMenu, $username, $freigabenSidebar, $indexedArrayGeraete;

    if (!$renderMenu) { return; }
    
    if ($mode === 'button') {
        ?>
        <!-- Sidebar Toggle Button -->
        <button class="sidebar-toggle" id="sidebar-toggle" aria-label="Navigation öffnen">
            <span></span>
            <span></span>
            <span></span>
        </button>
    <?php } elseif ($mode === 'modal') { ?>
    <!-- Sidebar Overlay -->
    <div class="sidebar-overlay" id="sidebar-overlay"></div>

    <!-- Sidebar Panel -->
    <nav class="sidebar-nav" id="sidebar-nav">
        <div class="sidebar-header">
            <h3>Navigation</h3>
            <button class="sidebar-close-btn" id="sidebar-close" aria-label="Schliessen">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/>
                </svg>
            </button>
        </div>

        <?php if ($isWKL && ($isTrainer || $isKampfrichter || true)): ?>
        <div class="sidebar-section-label">Allgemein</div>
        <?php endif; ?>

        <ul class="sidebar-links">
            <?php foreach ($links as $i => $link):
                $isCurrentPage = ($currentPage === $link['key']);
                $activeClass = $isCurrentPage ? ' active' : '';
                $icon = $icons[$link['key']] ?? '';
                $freigbenArrayName = 'freigaben' . ucfirst($link['key']);

                // Insert section divider before WKL-only links
                if ($isWKL && $link['key'] === 'rechnungen' && $i > 0): ?>
                    </ul>
                    <div class="sidebar-section-label">WK-Leitung</div>
                    <ul class="sidebar-links">
                <?php endif; ?>

                <li>
                    <a href="<?php echo $link['url']; ?>" class="<?php echo trim($activeClass); ?>">
                        <?php echo $icon; ?>
                        <?php echo htmlspecialchars($link['label']); ?>
                    </a>
                </li>
                <?php if ($isCurrentPage && $link['freigaben'] === true && isset($freigabenSidebar[$freigbenArrayName]) && count($freigabenSidebar[$freigbenArrayName]) > 1) : ?>
                    <?php $selectedFreigabe = ($currentPage === 'kampfrichter') ? $_SESSION['selectedFreigabeIdKampfrichter'] : $_SESSION['selectedFreigabe' . ucfirst($link['key'])] ?? ''; ?>
                    <li class="sidebar-li-freigaben">
                        <label class="sidebar-freigaben-label" for="selectTriggerFreigabe">Freigabe</label>
                        <div class="customSelect" id="selectedOption" data-value="[]">
                            <button type="button" id="selectTriggerFreigabe" class="selectTriggerSidebar" aria-expanded="false">
                                <span class="selectLabel">
                                    <?= htmlspecialchars(($currentPage === 'kampfrichter') ? (($selectedFreigabe !== 'A') ? $indexedArrayGeraete[$selectedFreigabe] ?? $selectedFreigabe : 'Admin') : $selectedFreigabe) ?>
                                </span>
                                <svg class="selectArrow" xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' height="14" width="14">
                                    <path d='M6 9L12 15L18 9' stroke='currentColor' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'/>
                                </svg>
                            </button>
                            <ul class="selectOptionsSidebar">
                                <?php foreach ($freigabenSidebar[$freigbenArrayName] as $f) :?>
                                    <?php $selected = ($f === $selectedFreigabe) ? 'selected' : '' ?>
                                    <li data-value="<?= htmlspecialchars($f) ?>" class="<?= $selected ?>"><?= htmlspecialchars(($currentPage === 'kampfrichter') ? (($f !== 'A') ? $indexedArrayGeraete[$f] ?? $f : 'Admin') : $f) ?></li>
                                <?php endforeach; ?>
                            </ul>
                            <input type="hidden" name="type" class="selectValue" id="freigabenSidebarSelect" value="">
                        </div>
                    </li>
                <?php endif; ?>
            <?php endforeach; ?>
        </ul>


            <?php
            if (isset($username)) : ?>
                <div class="sidebarUsername">Benutzer: <?= $username ?></div>
            <?php endif; ?>


        <div class="sidebar-footer">
            <form method="POST" action="" class="abmelden"><input class="abmeldenbutton" type="submit" href="?logout=1" name="abmelden" value="Abmelden"></form>
        </div>
    </nav>

    <script>

    window.CSRF_TOKEN = "<?= $csrf_token ?? $_SESSION['csrf_token'] ?? '' ?>";

    const siteType = '<?= $currentPage ?>';
    // Close button binding (inline to avoid race condition with sidebar.js)
    document.addEventListener('DOMContentLoaded', function() {
        var closeBtn = document.getElementById('sidebar-close');
        if (closeBtn) {
            closeBtn.addEventListener('click', function() {
                document.getElementById('sidebar-nav').classList.remove('open');
                document.getElementById('sidebar-overlay').classList.remove('open');
                document.getElementById('sidebar-toggle').classList.remove('open');
                localStorage.setItem('intern_sidebar_open', 'false');
            });
        }
    });
    </script>
    <script src="/intern/js/sidebar.js"></script>

    <?php 
    }
}


