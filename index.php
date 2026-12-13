<?php
// RISE - Developing Tomorrow's Champions
// Production-ready Single Page PHP Application

require_once __DIR__ . '/db.php';

// ── POST handler: save_profile ──────────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'save_profile') {
    header('Content-Type: application/json; charset=utf-8');
    try {
        $db = getDB();
        $p = $_POST;
        $int = fn($k, $d = 0) => (int) ($p[$k] ?? $d);
        $str = fn($k, $d = '') => mb_substr(strip_tags((string) ($p[$k] ?? $d)), 0, 120);

        $sql = "INSERT INTO scouted_profiles (
            player_id, long_name, short_name, nationality_name, club_name,
            player_positions, preferred_foot, age, height_cm, weight_kg,
            international_reputation,
            movement_acceleration, movement_sprint_speed,
            power_stamina, power_strength,
            attacking_finishing, skill_ball_control,
            attacking_short_passing, skill_long_passing,
            power_shot_power, mentality_vision,
            defending_marking_awareness, defending_standing_tackle,
            defending_sliding_tackle, mentality_aggression,
            calculated_overall, calculated_potential, calculated_value
        ) VALUES (
            :player_id, :long_name, :short_name, :nationality_name, :club_name,
            :player_positions, :preferred_foot, :age, :height_cm, :weight_kg,
            :international_reputation,
            :movement_acceleration, :movement_sprint_speed,
            :power_stamina, :power_strength,
            :attacking_finishing, :skill_ball_control,
            :attacking_short_passing, :skill_long_passing,
            :power_shot_power, :mentality_vision,
            :defending_marking_awareness, :defending_standing_tackle,
            :defending_sliding_tackle, :mentality_aggression,
            :calculated_overall, :calculated_potential, :calculated_value
        )";

        $stmt = $db->prepare($sql);
        $stmt->execute([
            ':player_id' => $int('player_id', 999999),
            ':long_name' => $str('long_name'),
            ':short_name' => $str('short_name'),
            ':nationality_name' => $str('nationality_name'),
            ':club_name' => $str('club_name'),
            ':player_positions' => $str('player_positions'),
            ':preferred_foot' => $str('preferred_foot', 'Right'),
            ':age' => $int('age', 17),
            ':height_cm' => $int('height_cm'),
            ':weight_kg' => $int('weight_kg'),
            ':international_reputation' => $int('international_reputation', 1),
            ':movement_acceleration' => $int('movement_acceleration'),
            ':movement_sprint_speed' => $int('movement_sprint_speed'),
            ':power_stamina' => $int('power_stamina'),
            ':power_strength' => $int('power_strength'),
            ':attacking_finishing' => $int('attacking_finishing'),
            ':skill_ball_control' => $int('skill_ball_control'),
            ':attacking_short_passing' => $int('attacking_short_passing'),
            ':skill_long_passing' => $int('skill_long_passing'),
            ':power_shot_power' => $int('power_shot_power'),
            ':mentality_vision' => $int('mentality_vision'),
            ':defending_marking_awareness' => $int('defending_marking_awareness'),
            ':defending_standing_tackle' => $int('defending_standing_tackle'),
            ':defending_sliding_tackle' => $int('defending_sliding_tackle'),
            ':mentality_aggression' => $int('mentality_aggression'),
            ':calculated_overall' => $int('calculated_overall'),
            ':calculated_potential' => $int('calculated_potential'),
            ':calculated_value' => $int('calculated_value'),
        ]);

        echo json_encode(['success' => true, 'id' => $db->lastInsertId()]);
    } catch (Throwable $e) {
        http_response_code(500);
        echo json_encode(['success' => false, 'error' => $e->getMessage()]);
    }
    exit;
}

// ── GET handler: get_scouted_profiles ─────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'GET' && ($_GET['action'] ?? '') === 'get_scouted_profiles') {
    header('Content-Type: application/json; charset=utf-8');
    try {
        $db = getDB();
        $rows = $db->query('SELECT * FROM scouted_profiles ORDER BY saved_at DESC')->fetchAll();
        $intCols = [
            'id',
            'player_id',
            'age',
            'height_cm',
            'weight_kg',
            'international_reputation',
            'movement_acceleration',
            'movement_sprint_speed',
            'power_stamina',
            'power_strength',
            'attacking_finishing',
            'skill_ball_control',
            'attacking_short_passing',
            'skill_long_passing',
            'power_shot_power',
            'mentality_vision',
            'defending_marking_awareness',
            'defending_standing_tackle',
            'defending_sliding_tackle',
            'mentality_aggression',
            'calculated_overall',
            'calculated_potential',
            'calculated_value'
        ];
        foreach ($rows as &$row) {
            foreach ($intCols as $col) {
                if (isset($row[$col]))
                    $row[$col] = (int) $row[$col];
            }
        }
        echo json_encode(['success' => true, 'data' => $rows]);
    } catch (Throwable $e) {
        http_response_code(500);
        echo json_encode(['success' => false, 'error' => $e->getMessage()]);
    }
    exit;
}

// ── POST handler: delete_scouted_profile ─────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'delete_scouted_profile') {
    header('Content-Type: application/json; charset=utf-8');
    try {
        $db = getDB();
        $id = (int) ($_POST['id'] ?? 0);
        $stmt = $db->prepare('DELETE FROM scouted_profiles WHERE id = :id');
        $stmt->execute([':id' => $id]);
        echo json_encode(['success' => true]);
    } catch (Throwable $e) {
        http_response_code(500);
        echo json_encode(['success' => false, 'error' => $e->getMessage()]);
    }
    exit;
}

// ── Normal page request ─────────────────────────────────────────────────────

// Load Coefficients
$coefficients_file = __DIR__ . '/model_coefficients.json';
if (file_exists($coefficients_file)) {
    $coefficients_json = file_get_contents($coefficients_file);
} else {
    // Fallback model weights if json is missing
    $coefficients_json = json_encode([
        "intercept" => 34.45974989594305,
        "coefficients" => [
            "age" => -0.7048801602056662,
            "height_cm" => 0.0674146632671545,
            "weight_kg" => 0.019065356313923247,
            "movement_sprint_speed" => 0.04746069033580119,
            "power_stamina" => -0.030910891789894757,
            "power_strength" => 0.0675622899745807,
            "movement_balance" => 0.012189819794386363,
            "attacking_crossing" => -0.025699139778190314,
            "attacking_finishing" => 0.06435594258366771,
            "skill_dribbling" => 0.0040648108516086676,
            "skill_ball_control" => 0.39057233064736424,
            "defending" => 0.14583175455645897
        ]
    ]);
}

// Load Top 100 Players from MySQL
try {
    $db = getDB();
    $rows = $db->query('SELECT * FROM players ORDER BY overall DESC LIMIT 100')->fetchAll();
    $intCols = [
        'player_id',
        'overall',
        'potential',
        'value_eur',
        'wage_eur',
        'age',
        'height_cm',
        'weight_kg',
        'club_jersey_number',
        'weak_foot',
        'skill_moves',
        'international_reputation',
        'release_clause_eur',
        'pace',
        'shooting',
        'passing',
        'dribbling',
        'defending',
        'physic',
        'attacking_crossing',
        'attacking_finishing',
        'attacking_heading_accuracy',
        'attacking_short_passing',
        'attacking_volleys',
        'skill_dribbling',
        'skill_curve',
        'skill_fk_accuracy',
        'skill_long_passing',
        'skill_ball_control',
        'movement_acceleration',
        'movement_sprint_speed',
        'movement_agility',
        'movement_reactions',
        'movement_balance',
        'power_shot_power',
        'power_jumping',
        'power_stamina',
        'power_strength',
        'power_long_shots',
        'mentality_aggression',
        'mentality_interceptions',
        'mentality_positioning',
        'mentality_vision',
        'mentality_penalties',
        'mentality_composure',
        'defending_marking_awareness',
        'defending_standing_tackle',
        'defending_sliding_tackle',
        'goalkeeping_diving',
        'goalkeeping_handling',
        'goalkeeping_kicking',
        'goalkeeping_positioning',
        'goalkeeping_reflexes',
        'goalkeeping_speed',
        'st',
        'cf',
        'lw',
        'rw',
        'cam',
        'cm',
        'cdm',
        'cb',
        'lb',
        'rb',
        'gk'
    ];
    foreach ($rows as &$row) {
        foreach ($intCols as $col) {
            if (isset($row[$col]))
                $row[$col] = (int) $row[$col];
        }
    }
    unset($row);
    $preloaded_players_json = json_encode(array_values($rows), JSON_UNESCAPED_UNICODE);
} catch (Throwable $e) {
    $top_100_file = __DIR__ . '/top_100_players.json';
    $preloaded_players_json = file_exists($top_100_file) ? file_get_contents($top_100_file) : '[]';
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>RISE - Developing Tomorrow's Champions | Football Talent Analysis System</title>
    <!-- Tailwind CSS Dynamic Play CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        slate: {
                            950: '#060410',
                        }
                    }
                }
            }
        }
    </script>
    <!-- Premium Google Fonts for Arabic/English dual balance -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;500;600;700;800&family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=Space+Grotesk:wght@400;500;600;700&display=swap"
        rel="stylesheet">
    <!-- Lucide Icons CDN -->
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
        body {
            font-family: 'Cairo', 'Plus Jakarta Sans', sans-serif;
            background-color: #060410;
        }

        .space-font {
            font-family: 'Space Grotesk', sans-serif;
        }

        /* Glassmorphism custom components */
        .glass-panel {
            background: rgba(9, 7, 28, 0.45);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(88, 75, 138, 0.15);
        }

        /* Custom scrollbar */
        ::-webkit-scrollbar {
            width: 8px;
        }

        ::-webkit-scrollbar-track {
            background: #060410;
        }

        ::-webkit-scrollbar-thumb {
            background: #2e1d5a;
            border-radius: 4px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: #4a308c;
        }

        /* Slider styling */
        input[type="range"] {
            -webkit-appearance: none;
            width: 100%;
            height: 6px;
            border-radius: 9999px;
            background: rgba(88, 75, 138, 0.2);
            outline: none;
        }

        /* Fade in animations */
        .animate-fade-in {
            animation: fadeIn 0.4s ease-out forwards;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(8px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js" integrity="sha512-GsLlZN/3F2ErC5ifS5QtgpiJtWd43JWSuIgh7mbzZ8zBps+dvLusV+eNQATqgA/HdeKFVgA5v3S/cIrLF7QnIg==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
</head>

<body class="text-[#E5E3EF] antialiased overflow-x-hidden selection:bg-amber-500 selection:text-slate-950" dir="ltr"
    id="body-root">

    <!-- Decorative cosmic stars backdrop -->
    <div
        class="absolute top-0 right-0 w-[550px] h-[550px] rounded-full bg-purple-950/15 blur-[140px] pointer-events-none -mr-80 -mt-24 z-0">
    </div>
    <div
        class="absolute top-[75vh] left-0 w-[450px] h-[450px] rounded-full bg-violet-950/10 blur-[130px] pointer-events-none -ml-80 z-0">
    </div>

    <!-- Main Navigation Header -->
    <header class="border-b border-purple-950/60 bg-[#070514]/90 backdrop-blur sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-20 flex items-center justify-between">
            <!-- Professional Logo Badge -->
            <div class="flex items-center gap-3 cursor-pointer" id="logo-btn">
                <div
                    class="relative flex items-center justify-center w-11 h-11">
                    <!-- <i data-lucide="triangle" class="w-6 h-6 text-[#fff]"></i> -->
                    <img src="data:image/png;base64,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" alt="Logo" class="w-11 h-11">
                </div>
                <div class="text-left">
                    <span
                        class="text-2xl font-black tracking-widest text-white block leading-none font-sans">RISE</span>
                    <span class="text-[9px] text-amber-400 font-bold tracking-widest leading-none block mt-1"
                        id="logo-sub-text">PLAYERS ANALYSIS SYSTEM</span>
                </div>
            </div>

            <!-- Navigation Links -->
            <nav
                class="hidden md:flex items-center gap-8 text-xs font-extrabold uppercase tracking-widest text-slate-300">
                <button id="nav-library-btn"
                    class="transition-colors duration-200 hover:text-amber-400 text-amber-400 border-b-2 border-amber-400 pb-1 cursor-pointer">
                    Player Library
                </button>
                <button id="nav-analyzer-btn"
                    class="transition-colors duration-200 hover:text-amber-400 cursor-pointer">
                    Scouting Analyzer
                </button>
                <button id="nav-compare-btn" class="transition-colors duration-200 hover:text-amber-400 cursor-pointer">
                    Compare Center
                </button>
                <button id="nav-scouted-btn" class="transition-colors duration-200 hover:text-amber-400 cursor-pointer">
                    Scouted Profiles
                </button>
            </nav>

            <!-- Language Toggle & Primary CTA -->
            <div class="flex items-center gap-4">
                <button id="lang-toggle-btn"
                    class="text-xs font-bold px-3.5 py-2 rounded-lg border border-purple-900 bg-purple-950/20 text-slate-300 hover:bg-purple-950/60 hover:text-white transition cursor-pointer">
                    العربية
                </button>
                <button id="cta-scout-btn"
                    class="px-4 py-2 rounded-xl bg-gradient-to-r from-amber-500 to-amber-600 text-slate-950 font-black text-xs tracking-wider transition hover:shadow-lg hover:shadow-amber-500/15 cursor-pointer flex items-center gap-1.5 justify-center">
                    <i data-lucide="sparkles" class="w-3.5 h-3.5"></i>
                    <span id="cta-btn-text">Scout Candidate</span>
                </button>
            </div>
        </div>
    </header>

    <!-- Main Workspace Container -->
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 relative z-10">

        <!-- TAB 1: PLAYER LIBRARY EXPLORER -->
        <section id="view-welcome" class="space-y-8 animate-fade-in">
            <!-- Hero Banner -->
            <div
                class="p-8 md:p-12 rounded-3xl border border-purple-950/50 bg-gradient-to-br from-purple-950/20 via-[#0d0a28]/60 to-[#060410] relative overflow-hidden">
                <div class="absolute top-0 right-0 w-64 h-64 bg-purple-700/5 rounded-full blur-3xl pointer-events-none">
                </div>
                <div class="space-y-4 relative z-10" id="hero-text-container">
                    <div
                        class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full border border-amber-500/20 bg-amber-500/10 text-amber-300 text-xs font-bold">
                        <i data-lucide="star" class="w-3.5 h-3.5 fill-amber-300 text-amber-300"></i>
                        <span id="hero-tag">PLAYERS ANALYSIS SYSTEM</span>
                    </div>
                    <h1 class="text-4xl md:text-6xl font-black text-white tracking-tight leading-[1.12] mx-2"
                        style="margin-bottom:32px; margin-top: 32px;" id="hero-title">
                        RISE Professional Scout Hub
                    </h1>
                    <p class="text-slate-300 text-sm md:text-base max-w-3xl leading-relaxed" id="hero-desc">
                        Standardized against regression equations from the actual FIFA 23 historical male_players
                        dataset. Browse registered international superstars, inspect all 40+ attributes, compare future
                        progression lines, & assess candidate suitabilities instantly with zero offline limits.
                    </p>
                </div>
            </div>

            <!-- Search, Filter & Meta Row -->
            <div class="grid grid-cols-1 md:grid-cols-12 gap-4 items-center">
                <!-- Search Input -->
                <div class="md:col-span-5 relative">
                    <i data-lucide="search" class="w-4 h-4 text-slate-400 absolute left-3.5 top-3.5"></i>
                    <input type="text" id="library-search-input" placeholder="Search by name, club, or nationality..."
                        class="w-full bg-purple-950/15 border border-purple-900/40 focus:border-amber-400/80 rounded-xl pl-10 pr-4 py-3 text-sm text-white focus:outline-none transition-colors" />
                </div>

                <!-- Position Category Filters -->
                <div class="md:col-span-4 flex items-center gap-2">
                    <span class="text-xs font-bold text-slate-400 whitespace-nowrap" id="filter-label">Position:</span>
                    <div class="flex flex-wrap gap-1.5" id="position-filter-container">
                        <!-- Filled by JS -->
                    </div>
                </div>

                <!-- Match Count Meta -->
                <div class="md:col-span-3 text-sm font-bold text-slate-300 text-right md:text-right"
                    id="match-count-meta">
                    0 players matching search criteria
                </div>
            </div>

            <!-- Library Players Grid -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6" id="players-grid">
                <!-- Filled dynamically by JS -->
            </div>

            <!-- Pagination Controls -->
            <div class="flex justify-center items-center gap-4 mt-8 pt-4 border-t border-purple-950/20"
                id="pagination-container">
                <!-- Injected by JS -->
            </div>
        </section>

        <!-- TAB 2: ACTIVE SCOUT WORKSPACE (ANALYZER) -->
        <section id="view-scout" class="space-y-8 animate-fade-in hidden">
            <!-- Scout View Title Block -->
            <div class="flex flex-wrap items-center justify-between gap-4 border-b border-purple-950 pb-5"
                id="scout-title-row">
                <div class="space-y-1 text-left" id="scout-title-text">
                    <h1 class="text-3xl font-black text-white" id="scout-main-title">Interactive Attribute Tuner &
                        Prediction Model</h1>
                    <p class="text-xs text-slate-400" id="scout-sub-title">Real-time regression evaluations with
                        immediate physical & technical coefficient multipliers. Zero database constraints.</p>
                </div>
                <div class="flex gap-2">
                    <button id="scout-cancel-btn"
                        class="px-4 py-2 rounded-xl text-xs font-bold border border-purple-900 bg-purple-950/15 text-slate-300 hover:text-white hover:bg-purple-900/20 transition cursor-pointer">
                        Cancel & Back
                    </button>
                    <button id="scout-save-btn"
                        class="px-4 py-2 rounded-xl text-xs font-bold bg-[#140e34] border border-cyan-500/30 text-cyan-300 hover:bg-purple-950/50 transition cursor-pointer">
                        Save Profile Report
                    </button>
                </div>
            </div>

            <!-- Scouting Layout Split -->
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
                <!-- Sliders Panel - Left 7 Columns -->
                <div class="lg:col-span-7 space-y-6">
                    <!-- Biographical Metadata Fields -->
                    <div class="p-6 rounded-2xl glass-panel space-y-5">
                        <div class="flex items-center gap-2 border-b border-purple-950/60 pb-2.5">
                            <i data-lucide="user" class="w-5 h-5 text-amber-400"></i>
                            <h3 class="text-sm font-extrabold uppercase tracking-widest text-white" id="bio-form-title">
                                1. Player bio-information from FIFA 23 columns
                            </h3>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4" id="bio-inputs-grid">
                            <!-- Filled dynamically by JS once, modified values processed reactively without rebuilding inputs -->
                        </div>
                    </div>

                    <!-- Attribute Sliders Group -->
                    <div class="p-6 rounded-2xl glass-panel space-y-6">
                        <div class="flex items-center gap-2 border-b border-purple-950/60 pb-2.5 justify-between">
                            <div class="flex items-center gap-2">
                                <i data-lucide="dumbbell" class="w-5 h-5 text-amber-400"></i>
                                <h3 class="text-sm font-extrabold uppercase tracking-widest text-white"
                                    id="attr-panel-title">
                                    2. Detail Technical, Physical & Mental sliders
                                </h3>
                            </div>
                            <span class="text-[10px] text-slate-400 font-mono">FIFA 23 Columns Mapping</span>
                        </div>

                        <!-- Sliders Content Blocks -->
                        <div class="space-y-6" id="attribute-sliders-container">
                            <!-- Sliders populated dynamically by JS once -->
                        </div>
                    </div>
                </div>

                <!-- Dashboard metrics - Right 5 Columns -->
                <div class="lg:col-span-12 xl:col-span-5 space-y-6">
                    <!-- Live Inference Output Summary -->
                    <div
                        class="p-6 rounded-2xl border border-amber-500/20 bg-gradient-to-br from-amber-500/5 to-purple-950/30 flex flex-col items-center text-center space-y-4 shadow-xl relative overflow-hidden">
                        <div
                            class="absolute top-0 right-0 w-24 h-24 bg-amber-400/5 rounded-full blur-xl pointer-events-none">
                        </div>
                        <span class="text-[11px] font-black uppercase tracking-widest text-amber-400 font-mono"
                            id="scout-summary-engine-title">
                            RISE MODEL LIVE PREDICTION ENGINE
                        </span>

                        <div class="grid grid-cols-2 gap-8 w-full border-t border-b border-purple-950/30 py-4">
                            <div class="space-y-1 border-r border-purple-950/30">
                                <span class="block text-[10px] text-slate-400 font-bold uppercase tracking-widest"
                                    id="lbl-curr-ovr">Current Rating</span>
                                <span class="text-4xl md:text-5xl font-black text-white font-sans block"
                                    id="calc-val-ovr">--</span>
                                <span class="text-xs text-slate-400" id="lbl-derived-ovr">Derived OVR</span>
                            </div>
                            <div class="space-y-1">
                                <span
                                    class="block text-[10px] text-slate-400 font-bold uppercase tracking-widest text-[#22c55e]"
                                    id="lbl-peak-pot">Peak Potential</span>
                                <span class="text-4xl md:text-5xl font-black text-[#22c55e] font-sans block"
                                    id="calc-val-pot">--</span>
                                <span class="text-xs text-slate-400" id="lbl-future-ceiling">Future Ceiling</span>
                            </div>
                        </div>

                        <div class="w-full text-xs text-slate-300 space-y-1 text-left px-2"
                            id="scout-recommendation-row">
                            <div class="flex justify-between w-full">
                                <span id="lbl-rec">Scout Recommendation:</span>
                                <span class="font-extrabold text-amber-300 text-right" id="calc-val-rec">--</span>
                            </div>
                        </div>
                    </div>

                    <!-- SVG Radar Hexagon -->
                    <div class="p-6 rounded-2xl glass-panel flex flex-col items-center">
                        <div class="w-full text-left pb-3 border-b border-purple-950/30 mb-4 flex justify-between items-center"
                            id="radar-title-row">
                            <h3 class="text-xs font-bold uppercase tracking-widest text-white" id="lbl-radar-title">3.
                                Physical & Technical Hexagon</h3>
                            <span class="text-[10px] text-amber-400 uppercase font-bold tracking-widest font-mono">Radar
                                Model</span>
                        </div>
                        <div class="relative w-full max-w-[240px] aspect-square" id="radar-chart-container">
                            <!-- Injected by JS -->
                        </div>
                    </div>

                    <!-- Contractual Projections Block -->
                    <div class="p-6 rounded-2xl glass-panel space-y-4">
                        <div class="border-b border-purple-950/30 pb-2.5 flex justify-between items-center"
                            id="contract-title-row">
                            <h3 class="text-xs font-bold uppercase tracking-widest text-white" id="lbl-contract-title">
                                4. Predicted Contractual & Market Matrix</h3>
                            <span class="text-[10px] text-indigo-400 font-mono">Bespoke Algorithmic Evaluation</span>
                        </div>
                        <div class="grid grid-cols-3 gap-3 text-center">
                            <div class="p-3 bg-purple-950/15 border border-purple-900/30 rounded-xl space-y-1">
                                <span class="text-[9px] text-slate-400 font-bold block uppercase" id="lbl-mval">Market
                                    Value</span>
                                <span class="text-sm font-extrabold text-amber-400 font-mono block"
                                    id="calc-val-mval">--</span>
                            </div>
                            <div class="p-3 bg-purple-950/15 border border-purple-900/30 rounded-xl space-y-1">
                                <span class="text-[9px] text-slate-400 font-bold block uppercase" id="lbl-wage">Weekly
                                    Wage</span>
                                <span class="text-sm font-extrabold text-white font-mono block"
                                    id="calc-val-wage">--</span>
                            </div>
                            <div class="p-3 bg-purple-950/15 border border-purple-900/30 rounded-xl space-y-1">
                                <span class="text-[9px] text-slate-400 font-bold block uppercase"
                                    id="lbl-release">Release Clause</span>
                                <span class="text-sm font-extrabold text-teal-400 font-mono block"
                                    id="calc-val-release">--</span>
                            </div>
                        </div>
                    </div>

                    <!-- SVG Line Career Trend Chart -->
                    <div class="p-6 rounded-2xl glass-panel space-y-4">
                        <div class="border-b border-purple-950/30 pb-2.5 flex justify-between items-center"
                            id="trend-title-row">
                            <h3 class="text-xs font-bold uppercase tracking-widest text-white" id="lbl-trend-title">5.
                                Expected Career Rating Trend Line</h3>
                            <i data-lucide="trending-up" class="w-4 h-4 text-emerald-400"></i>
                        </div>
                        <div class="w-full relative h-[160px] flex items-center justify-center pt-2"
                            id="trend-chart-container">
                            <!-- Injected by JS -->
                        </div>
                    </div>

                    <!-- Developmental Blueprint Advice -->
                    <div class="p-6 rounded-2xl glass-panel space-y-4">
                        <div class="flex items-center gap-2 border-b border-purple-950/30 pb-2.5">
                            <i data-lucide="check-circle-2" class="w-4 h-4 text-emerald-400"></i>
                            <h3 class="text-xs font-bold uppercase tracking-widest text-white" id="lbl-advice-title">6.
                                Tactical Blueprint & Custom Focus Areas</h3>
                        </div>
                        <ul class="text-xs space-y-3 text-slate-300 rounded-xl bg-purple-950/10 p-3 border border-purple-900/20"
                            id="advice-list">
                            <!-- Filled dynamically by JS -->
                        </ul>
                    </div>
                </div>
            </div>
        </section>

        <!-- TAB 3: DUAL PLAYER COMPARE CENTER -->
        <section id="view-compare" class="space-y-8 animate-fade-in hidden">
            <!-- Compare Header -->
            <div class="flex flex-wrap items-center justify-between gap-4 border-b border-purple-950 pb-5"
                id="compare-title-row">
                <div class="space-y-1 text-left" id="compare-title-text">
                    <h1 class="text-3xl font-black text-white" id="compare-main-title">Side-by-Side Dual Player
                        Comparison</h1>
                    <p class="text-xs text-slate-400" id="compare-sub-title">Detailed attribute evaluation for critical
                        recruitment decision matrices. Compare pace, stamina, mentality & defensive traits.</p>
                </div>
                <button id="compare-back-btn"
                    class="px-4 py-2 rounded-xl text-xs font-bold border border-purple-900 bg-purple-950/15 text-slate-300 hover:text-white hover:bg-purple-900/20 transition cursor-pointer">
                    Back to Database
                </button>
            </div>

            <!-- Double Select Selector Cards -->
            <div
                class="grid grid-cols-1 md:grid-cols-2 gap-8 bg-[#09071c]/45 p-6 rounded-2xl border border-purple-950/60 relative">
                <!-- Selector Left (A) -->
                <div class="space-y-2">
                    <label class="text-xs font-bold text-amber-400 block" id="lbl-select-a">Select Player A (Left
                        Target)</label>
                    <select id="compare-select-a"
                        class="w-full bg-[#0a0721] border border-purple-900/65 rounded-xl px-4 py-3 text-sm text-white focus:outline-none transition-all">
                        <!-- Injected by JS -->
                    </select>

                    <div class="p-4 rounded-xl bg-purple-950/10 border border-purple-900/20 space-y-2 mt-2"
                        id="compare-summary-card-a">
                        <!-- Injected by JS -->
                    </div>
                </div>

                <!-- Selector Right (B) -->
                <div class="space-y-2">
                    <label class="text-xs font-bold text-teal-400 block" id="lbl-select-b">Select Player B (Right
                        Target)</label>
                    <select id="compare-select-b"
                        class="w-full bg-[#0a0721] border border-purple-900/65 rounded-xl px-4 py-3 text-sm text-white focus:outline-none transition-all">
                        <!-- Injected by JS -->
                    </select>

                    <div class="p-4 rounded-xl bg-purple-950/10 border border-purple-900/20 space-y-2 mt-2"
                        id="compare-summary-card-b">
                        <!-- Injected by JS -->
                    </div>
                </div>
            </div>

            <!-- Attribute face-off stats list card -->
            <div class="p-6 rounded-2xl glass-panel space-y-6">
                <div class="border-b border-purple-950/30 pb-3 flex justify-between items-center"
                    id="compare-table-title-row">
                    <h3 class="text-sm font-extrabold uppercase tracking-widest text-white" id="lbl-faceoff-title">
                        Detailed Attribute Face-off Matrix</h3>
                    <span class="text-xs text-slate-400" id="lbl-faceoff-sub">Superstar vs Superstar</span>
                </div>
                <div class="space-y-1" id="compare-bars-list">
                    <!-- Injected by JS -->
                </div>

                <!-- Non-numeric details card columns -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 pt-4 border-t border-purple-950/30 text-xs"
                    id="compare-traits-row">
                    <div class="p-4 rounded-xl bg-purple-950/10 border border-purple-900/20 space-y-3"
                        id="compare-traits-a">
                        <!-- Injected by JS -->
                    </div>
                    <div class="p-4 rounded-xl bg-purple-950/10 border border-purple-900/20 space-y-3"
                        id="compare-traits-b">
                        <!-- Injected by JS -->
                    </div>
                </div>
            </div>
        </section>

        <!-- TAB 4: SCOUTED CANDIDATES HUB -->
        <section id="view-scouted" class="space-y-8 animate-fade-in hidden">
            <!-- Header Row -->
            <div class="flex flex-wrap items-center justify-between gap-4 border-b border-purple-950 pb-5">
                <div class="space-y-1 text-left">
                    <h1 class="text-3xl font-black text-white" id="scouted-main-title">Scouted Candidates Hub</h1>
                    <p class="text-xs text-slate-400" id="scouted-sub-title">Review, manage, tune, and export saved
                        profile reports synced to the local database.</p>
                </div>
                <button id="cta-scout-btn" onclick="state.scoutedPlayer = getCustomPlayer();
                        initScoutInputsDOM(true);
                        setView('scout');"
                    class="px-4 py-2 rounded-xl bg-gradient-to-r from-amber-500 to-amber-600 text-slate-950 font-black text-xs tracking-wider transition hover:shadow-lg hover:shadow-amber-500/15 cursor-pointer flex items-center gap-1.5 justify-center">
                    <i data-lucide="sparkles" class="w-3.5 h-3.5"></i>
                    <span id="cta-btn-text">Scout Candidate</span>
                </button>
            </div>

            <!-- Scouted candidates grid container -->
            <div id="scouted-profiles-list" class="space-y-6">
                <!-- Injected dynamically by JS -->
            </div>
        </section>

    </main>

    <!-- Slide Saved Notification Toast -->
    <div id="save-toast"
        class="fixed bottom-6 right-6 z-50 bg-[#161233] border-l-4 border-green-500 text-white px-5 py-3.5 rounded-xl shadow-2xl flex items-center gap-3 hidden animate-slide-in">
        <i data-lucide="check-circle-2" id="toast-icon" class="w-5 h-5 text-green-500"></i>
        <div class="text-xs">
            <p class="font-bold" id="toast-title">Simulation report synchronized</p>
            <p class="text-slate-400 mt-0.5" id="toast-sub">Profile saved to database.</p>
        </div>
    </div>

    <!-- Page Footer -->
    <footer class="border-t border-purple-950/60 bg-[#04030a]/80 py-8 text-center text-xs text-slate-500 relative z-10">
        <p class="max-w-2xl mx-auto px-4 leading-relaxed" id="footer-text">
            © 2026 RISE Athletic Performance System. Designed exclusively for elite scouts and soccer academicians.
            Built natively utilizing offline physical regressions mapped against the real FIFA 23 Legacy variables.
        </p>
    </footer>

    <!-- JS Core Script -->
    <script>
        // Loaded dynamic Linear Regression weights from model_coefficients.json
        const MODEL_WEIGHTS = <?php echo $coefficients_json; ?>;

        // Static preloaded top 100 players from JSON file
        const PRELOADED_PLAYERS = <?php echo $preloaded_players_json; ?>;

        // Reactive UI State management
        const state = {
            activeView: 'welcome', // 'welcome' | 'scout' | 'compare' | 'scouted'
            isLtr: true,
            searchQuery: '',
            selectedPositionFilter: 'All',
            currentPage: 1,
            itemsPerPage: 12,
            comparePlayerIdA: PRELOADED_PLAYERS.length ? PRELOADED_PLAYERS[0].player_id : 165153,
            comparePlayerIdB: PRELOADED_PLAYERS.length > 1 ? PRELOADED_PLAYERS[1].player_id : 231747,
            scoutedPlayer: getCustomPlayer(),
            scoutedProfiles: []
        };

        // Translations Dictionary
        const T = {
            "Player Library": { en: "Player Library", ar: "مكتبة اللاعبين" },
            "Scouting Analyzer": { en: "Scouting Analyzer", ar: "مختبر تقييم المهارات" },
            "Compare Center": { en: "Compare Center", ar: "مقارنة ثنائية" },
            "Scout Candidate": { en: "Scout Candidate", ar: "تقييم مرشح جديد" },
            "PLAYERS ANALYSIS SYSTEM": { en: "PLAYERS ANALYSIS SYSTEM", ar: "نظام تحليل اللاعبين" },
            "RISE Professional Scout Hub": { en: "RISE Professional Scout Hub", ar: "المقر الاحترافي لاستكشاف مهارات RISE" },
            "hero_desc": {
                en: "Standardized against regression equations from the actual FIFA 23 historical male_players dataset. Browse registered international superstars, inspect all 40+ attributes, compare future progression lines, & assess candidate suitabilities instantly with zero offline limits.",
                ar: "بوابة إحصائية متكاملة قائمة على خصائص وعوامد قاعدة بيانات لاعبي كرة القدم (FIFA 23 male_players). تصفح الهياكل المهارية الحقيقية لكبار نجوم العالم، حلل منحنيات التطور، وأطلق تقارير الفحص الفوري لقرارات النوادي والأكاديميات الاستثمارية."
            },
            "Search by name, club, or nationality...": { en: "Search by name, club, or nationality...", ar: "ابحث بالاسم، النادي أو الجنسية المعتمدة..." },
            "Position:": { en: "Position:", ar: "المركز:" },
            "players matching search criteria": { en: "players matching search criteria", ar: "لاعبين يطابقون معايير البحث" },
            "Expected Peak potential:": { en: "Expected Peak potential:", ar: "القدرة المتوقعة القصوى:" },
            "Estimated Market Value:": { en: "Estimated Market Value:", ar: "القيمة التقريبية:" },
            "Preferred Foot / Skills:": { en: "Preferred Foot / Skills:", ar: "القدم المفضلة / المهارة:" },
            "Right": { en: "Right", ar: "اليمنى (Right)" },
            "Left": { en: "Left", ar: "اليسرى (Left)" },
            "Load into Scout Analyzer": { en: "Load into Scout Analyzer", ar: "عرض وتعديل المهارات" },
            "Select for Comparison": { en: "Select for Comparison", ar: "اختر للمقارنة" },
            "Cancel & Back": { en: "Cancel & Back", ar: "إلغاء والعودة للرئيسية" },
            "Save Profile Report": { en: "Save Profile Report", ar: "حفظ ومزامنة ملف الخصائص" },
            "Interactive Attribute Tuner & Prediction Model": { en: "Interactive Attribute Tuner & Prediction Model", ar: "مختبر تعديل خصائص اللاعب ونموذج التنبؤ" },
            "scout_sub_title": {
                en: "Real-time regression evaluations with immediate physical & technical coefficient multipliers. Zero database constraints.",
                ar: "تطبيق عملي لأوزان الأداء المستخرجة مباشرة من خوارزميات الذكاء الاصطناعي ومعادلات الأداء الرياضي لبيانات FIFA 23"
            },
            "1. Player bio-information from FIFA 23 columns": { en: "1. Player bio-information from FIFA 23 columns", ar: "1. البيانات الأساسية طبقاً لأعمدة FIFA 23" },
            "Player Name / Alias": { en: "Player Name / Alias", ar: "الاسم / المستعار" },
            "Current Age (15-40 Yrs)": { en: "Current Age (15-40 Yrs)", ar: "العمر الحالي (15-40 سنة)" },
            "Preferred Foot": { en: "Preferred Foot", ar: "القدم المفضلة" },
            "Height (cm)": { en: "Height (cm)", ar: "الطول (سم)" },
            "Weight (kg)": { en: "Weight (kg)", ar: "الوزن (كجم)" },
            "International Reputation": { en: "International Reputation", ar: "الشهرة الدولية (Reputation)" },
            "Nationality_name": { en: "Nationality_name", ar: "الجنسية المعتمدة" },
            "Club Name": { en: "Club Name", ar: "اسم ناديه الرياضي" },
            "Target Position Group": { en: "Target Position Group", ar: "المجموعة المركزية للمحاكاة" },
            "Striker": { en: "Striker", ar: "مهاجم صريح" },
            "Attacking Midfielder": { en: "Attacking Midfielder", ar: "صانع هجومي" },
            "Central Midfielder": { en: "Central Midfielder", ar: "وسط محوري" },
            "Defensive Midfielder": { en: "Defensive Midfielder", ar: "ارتكاز دفاعي" },
            "Central Guard": { en: "Central Guard", ar: "مدافع قلب" },
            "Winger Right": { en: "Winger Right", ar: "جناح أيمن" },
            "2. Detail Technical, Physical & Mental sliders": { en: "2. Detail Technical, Physical & Mental sliders", ar: "2. الخصائص الفنية، الجسدية والذهنية الفرعية" },
            "Movement & Power attributes": { en: "Movement & Power attributes", ar: "عوامل الحركة والقدرات البدنية" },
            "movement_acceleration": { en: "movement_acceleration (Acceleration)", ar: "معدل التسارع (Acceleration)" },
            "movement_sprint_speed": { en: "movement_sprint_speed (Sprint Speed)", ar: "سرعة الانطلاق (Sprint Speed)" },
            "power_stamina": { en: "power_stamina (Stamina)", ar: "تحمل ومخزون اللياقة (Stamina)" },
            "power_strength": { en: "power_strength (Strength)", ar: "القوة العضلية (Strength)" },
            "Attacking & Skill Attributes": { en: "Attacking & Skill Attributes", ar: "عوامل الهجوم ودقة المهارة بالكرة" },
            "attacking_finishing": { en: "attacking_finishing (Finishing)", ar: "إنهاء الهجمات (Finishing)" },
            "skill_ball_control": { en: "skill_ball_control (Ball Control)", ar: "التحكم في الكرة (Ball Control)" },
            "attacking_short_passing": { en: "attacking_short_passing (Short Passing)", ar: "التمرير القصير (Short Passing)" },
            "skill_long_passing": { en: "skill_long_passing (Long Passing)", ar: "التمرير الطويل (Long Passing)" },
            "power_shot_power": { en: "power_shot_power (Shot Power)", ar: "قوة التسديد (Shot Power)" },
            "mentality_vision": { en: "mentality_vision (Vision)", ar: "الرؤية التكتيكية الملهمة (Vision)" },
            "Defensive Guard Attributes": { en: "Defensive Guard Attributes", ar: "عوامل الدفاع والرقابة والالتحامات" },
            "defending_marking_awareness": { en: "defending_marking_awareness (Defensive Marking)", ar: "الوعي الدفاعي والرقابة (Marking)" },
            "defending_standing_tackle": { en: "defending_standing_tackle (Standing Tackle)", ar: "قطع الكرات بالتدخل الواقف (Standing Tackle)" },
            "defending_sliding_tackle": { en: "defending_sliding_tackle (Sliding Tackle)", ar: "افتلاك الكرات بالزحلقة (Sliding Tackle)" },
            "mentality_aggression": { en: "mentality_aggression (Aggression)", ar: "العدوانية والحماس البدني (Aggression)" },
            "RISE MODEL LIVE PREDICTION ENGINE": { en: "RISE MODEL LIVE PREDICTION ENGINE", ar: "النتائج الحية لمعادلات تقييم المواهب" },
            "Current Rating": { en: "Current Rating", ar: "التقييم الحالي" },
            "Derived OVR": { en: "Derived OVR", ar: "المقاس حالياً" },
            "Peak Potential": { en: "Peak Potential", ar: "المستوى الواعد الأقصى" },
            "Future Ceiling": { en: "Future Ceiling", ar: "السقف المستقبلي" },
            "Scout Recommendation:": { en: "Scout Recommendation:", ar: "استنتاج الكشاف:" },
            "Elite Target (Class A)": { en: "Elite Target (Class A)", ar: "فئة نخبة فائقة الأهمية (Class A)" },
            "Highly Recommended Target": { en: "Highly Recommended Target", ar: "التوصية: استقدام وتطوير" },
            "Developmental Candidate": { en: "Developmental Candidate", ar: "تحت مراقبة الأكاديمية" },
            "3. Physical & Technical Hexagon": { en: "3. Physical & Technical Hexagon", ar: "3. خريطة القوة السداسية الفنية" },
            "4. Predicted Contractual & Market Matrix": { en: "4. Predicted Contractual & Market Matrix", ar: "4. القيمة التسويقية وعقد احتراف النادي" },
            "Market Value": { en: "Market Value", ar: "القيمة التقريبية" },
            "Weekly Wage": { en: "Weekly Wage", ar: "الراتب الأسبوعي" },
            "Release Clause": { en: "Release Clause", ar: "قيمة كسر العقد" },
            "5. Expected Career Rating Trend Line": { en: "5. Expected Career Rating Trend Line", ar: "5. مسار تطور اللاعب التقديري حتى سن الثلاثين" },
            "6. Tactical Blueprint & Custom Focus Areas": { en: "6. Tactical Blueprint & Custom Focus Areas", ar: "6. التوجيهات التدريبية المخصصة للاعب" },
            "Side-by-Side Dual Player Comparison": { en: "Side-by-Side Dual Player Comparison", ar: "لوحة مقارنة ميزات وعمليات اللاعبين الثنائية" },
            "compare_sub_title": {
                en: "Detailed attribute evaluation for recruitment matrices. Compare pace, stamina, mentality & defensive traits.",
                ar: "لوحة كشافين مخصصة لمراجعة أرقام أي ثنائي كروي وفحص الفروق المباشرة بينهما لتحديد الأهداف الأنسب للفريق."
            },
            "Back to Database": { en: "Back to Database", ar: "الرجوع لمكتبة اللاعبين" },
            "Select Player A (Left Target)": { en: "Select Player A (Left Target)", ar: "اللاعب الأول (أقصى اليسار)" },
            "Select Player B (Right Target)": { en: "Select Player B (Right Target)", ar: "اللاعب الثاني (أقصى اليمين)" },
            "Detailed Attribute Face-off Matrix": { en: "Detailed Attribute Face-off Matrix", ar: "مصفوفة فحص الخصائص المباشرة" },
            "Superstar vs Superstar": { en: "Superstar vs Superstar", ar: "محترف ضد محترف" },
            "Overall Performance Capability (OVR)": { en: "Overall Performance Capability (OVR)", ar: "معدل الأداء الإجمالي (OVR)" },
            "Peak Training Outlook (POT)": { en: "Peak Training Outlook (POT)", ar: "سقف التطور والنمو (POT)" },
            "Movement Burst Speed (PACE)": { en: "Movement Burst Speed (PACE)", ar: "السرعة الكلية وانطلاق الحركة (PACE)" },
            "Shooting & Finishing Matrix": { en: "Shooting & Finishing Matrix", ar: "دقة الفعالية الهجومية والتسديد (SHO)" },
            "Passing & Direct Assists": { en: "Passing & Direct Assists", ar: "التمرير وبناء اللعب (PAS)" },
            "Dribbling Agile Dexterity": { en: "Dribbling Agile Dexterity", ar: "المراوغة والتحكم البارع بالكرة (DRI)" },
            "Defending & Tackles Strength": { en: "Defending & Tackles Strength", ar: "الأدوار الدفاعية وإيقاف الهجمات (DEF)" },
            "Physical stamina power": { en: "Physical stamina power", ar: "مستويات البناء الميكانيكي والتحمل (PHY)" },
            "Skill Ball Control under Pressure": { en: "Skill Ball Control under Pressure", ar: "التحكم الهادئ بالكرة تحت الضغط" },
            "Attacking short passing precision": { en: "Attacking short passing precision", ar: "التمرير القصير التكتيكي المضمون" },
            "Finishing efficiency ratio": { en: "Finishing efficiency ratio", ar: "إنهاء الفرص وتسجيل الأهداف" },
            "Shot Power power acceleration": { en: "Shot Power power acceleration", ar: "قوة إنضاج التسديدات والضربات" },
            "Athletic total Stamina": { en: "Athletic total Stamina", ar: "جهد التحمل البدني طوال 90 دقيقة" },
            "Defending Marking accuracy (Awareness)": { en: "Defending Marking accuracy (Awareness)", ar: "قدرة التغطية والتمركز الوقائي" },
            "Unique Traits & Tags": { en: "Unique Traits & Tags", ar: "السمات المميزة والتصنيفات" },
            "Player tags:": { en: "Player tags:", ar: "تصنيفات اللاعب:" },
            "Player traits:": { en: "Player traits:", ar: "سمات الأداء الموروثة:" },
            "Simulation report synchronized": { en: "Simulation report synchronized", ar: "تم المزامنة وحفظ ملف المحاكاة بنجاح" },
            "Local database stats updated.": { en: "Local database stats updated.", ar: "تم تخزين بيانات اللاعب بالمتغيرات المعدلة حالياً." },
            "Previous": { en: "Previous", ar: "السابق" },
            "Next": { en: "Next", ar: "التالي" },
            "Page": { en: "Page", ar: "صفحة" },
            "of": { en: "of", ar: "من" },
            "Scouted Profiles": { en: "Scouted Profiles", ar: "المرشحون المستكشفون" },
            "Scouted Candidates List": { en: "Scouted Candidates List", ar: "قائمة المرشحين المستكشفين" },
            "Export PDF": { en: "Export PDF", ar: "تصدير PDF" },
            "No scouted profiles saved yet.": { en: "No scouted profiles saved yet. Go to Scouting Analyzer to customize and save a profile.", ar: "لم يتم حفظ أي ملفات استكشاف حتى الآن. اذهب إلى محلل الاستكشاف لتعديل وحفظ ملف اللاعب." },
            "Delete": { en: "Delete", ar: "حذف" },
            "Tune": { en: "Tune", ar: "تعديل الخصائص" },
            "PDF": { en: "PDF", ar: "تصدير PDF" },
            "Saved:": { en: "Saved:", ar: "تاريخ الحفظ:" },
            "Ceiling POT:": { en: "Ceiling POT:", ar: "السقف الواعد (POT):" },
            "Est. Value:": { en: "Est. Value:", ar: "القيمة المتوقعة:" },
            "Age": { en: "Age", ar: "العمر" },
            "Height": { en: "Height", ar: "الطول" },
            "Weight": { en: "Weight", ar: "الوزن" },
            "Free Agent": { en: "Free Agent", ar: "لاعب حر" },
            "Error loading profiles:": { en: "Error loading profiles:", ar: "خطأ أثناء تحميل الملفات:" },
            "Use the Scouting Analyzer tab to create and save custom reports for players.": { en: "Use the Scouting Analyzer tab to create and save custom reports for players.", ar: "استخدم مبوبة 'محلل الاستكشاف' لبناء وحفظ تقارير مخصصة للاعبين المرشحين." },
            "Go to Analyzer": { en: "Go to Analyzer", ar: "انتقل للمحلل" },
            "footer_text": {
                en: "© 2026 RISE Athletic Performance System. Designed exclusively for elite scouts and soccer academicians. Built natively utilizing offline physical regressions mapped against the real FIFA 23 Legacy variables.",
                ar: "جميع الحقوق محفوظة © 2026 RISE لمراقبة وإعداد الأداء الكروي للشباب والناشئين. مصمّم خصيصاً للمدربين المهنيين ومعتمد بالكامل على أوزان المنحنيات الإحصائية وبناء الخصائص طبقاً لأعمدة FIFA 23 Legacy."
            }
        };

        const msg = (key, altEnText = '') => {
            if (T[key]) {
                return state.isLtr ? T[key].en : T[key].ar;
            }
            return altEnText || key;
        };

        // Pre-hydrated custom young player base
        function getCustomPlayer() {
            const saved = localStorage.getItem('scouted_custom_player');
            if (saved) {
                try {
                    return JSON.parse(saved);
                } catch (e) { }
            }
            return {
                player_id: 999999,
                short_name: "O. Al-Masri",
                long_name: "Othman Al-Masri",
                player_positions: "CAM, ST",
                overall: 73,
                potential: 89,
                value_eur: 6500000,
                wage_eur: 12000,
                age: 17,
                dob: "2008-01-15",
                height_cm: 178,
                weight_kg: 69,
                league_name: "Saudi Pro League",
                club_name: "Al-Hilal",
                club_position: "SUB",
                club_jersey_number: 14,
                nationality_name: "Saudi Arabia",
                preferred_foot: "Right",
                weak_foot: 4,
                skill_moves: 4,
                international_reputation: 1,
                work_rate: "High/Medium",
                body_type: "Lean",
                release_clause_eur: 15400000,
                player_tags: "#YoungTalent",
                player_traits: "Speed Dribbler, Flair, Finesse Shot",
                pace: 82,
                shooting: 74,
                passing: 73,
                dribbling: 78,
                defending: 50,
                physic: 65,
                attacking_crossing: 70,
                attacking_finishing: 76,
                attacking_heading_accuracy: 58,
                attacking_short_passing: 75,
                attacking_volleys: 63,
                skill_dribbling: 79,
                skill_curve: 71,
                skill_fk_accuracy: 64,
                skill_long_passing: 68,
                skill_ball_control: 78,
                movement_acceleration: 84,
                movement_sprint_speed: 81,
                movement_agility: 83,
                movement_reactions: 70,
                movement_balance: 79,
                power_shot_power: 73,
                power_jumping: 62,
                power_stamina: 74,
                power_strength: 63,
                power_long_shots: 71,
                mentality_aggression: 55,
                mentality_interceptions: 45,
                mentality_positioning: 75,
                mentality_vision: 76,
                mentality_penalties: 69,
                mentality_composure: 75,
                defending_marking_awareness: 42,
                defending_standing_tackle: 52,
                defending_sliding_tackle: 48,
                goalkeeping_diving: 11,
                goalkeeping_handling: 8,
                goalkeeping_kicking: 13,
                goalkeeping_positioning: 9,
                goalkeeping_reflexes: 10,
                goalkeeping_speed: 30,
                st: 72,
                cf: 74,
                lw: 75,
                rw: 75,
                cam: 75,
                cm: 70,
                cdm: 58,
                cb: 50,
                lb: 56,
                rb: 56,
                gk: 14,
                player_face_url: ""
            };
        }

        // Live ML Prediction calculations mapping
        function calculateLiveStats(player) {
            // 1. Calculate major card parameters as average of their constituent sub-attributes
            const calculatedPace = Math.round((player.movement_acceleration + player.movement_sprint_speed) / 2);
            const calculatedShooting = Math.round((player.attacking_finishing * 0.45) + (player.power_shot_power * 0.25) + (player.power_long_shots * 0.20) + (player.attacking_volleys * 0.10));
            const calculatedPassing = Math.round((player.attacking_short_passing * 0.35) + (player.mentality_vision * 0.30) + (player.skill_long_passing * 0.20) + (player.attacking_crossing * 0.15));
            const calculatedDribbling = Math.round((player.skill_ball_control * 0.35) + (player.skill_dribbling * 0.35) + (player.movement_agility * 0.20) + (player.movement_balance * 0.10));
            const calculatedDefending = Math.round((player.defending_standing_tackle * 0.40) + (player.defending_marking_awareness * 0.35) + (player.defending_sliding_tackle * 0.25));
            const calculatedPhysic = Math.round((player.power_strength * 0.50) + (player.power_stamina * 0.30) + (player.power_jumping * 0.15) + (player.mentality_aggression * 0.05));

            // 2. Position Based Overall calculation
            let baseOverall = 50;
            const pos = player.player_positions.split(',')[0].trim().toUpperCase();

            if (pos === 'ST' || pos === 'CF' || pos === 'STRIKER') {
                baseOverall = (calculatedShooting * 0.40) + (calculatedDribbling * 0.20) + (calculatedPace * 0.20) + (calculatedPassing * 0.10) + (calculatedPhysic * 0.10);
            } else if (pos === 'CAM' || pos === 'AM' || pos === 'RW' || pos === 'LW') {
                baseOverall = (calculatedDribbling * 0.35) + (calculatedPassing * 0.30) + (calculatedShooting * 0.15) + (calculatedPace * 0.15) + (calculatedPhysic * 0.05);
            } else if (pos === 'CM' || pos === 'LM' || pos === 'RM') {
                baseOverall = (calculatedPassing * 0.40) + (calculatedDribbling * 0.20) + (calculatedPhysic * 0.15) + (calculatedShooting * 0.10) + (calculatedDefending * 0.10) + (calculatedPace * 0.05);
            } else if (pos === 'CDM') {
                baseOverall = (calculatedDefending * 0.35) + (calculatedPhysic * 0.30) + (calculatedPassing * 0.25) + (calculatedDribbling * 0.10);
            } else if (pos === 'CB' || pos === 'LB' || pos === 'RB' || pos === 'DF') {
                baseOverall = (calculatedDefending * 0.45) + (calculatedPhysic * 0.30) + (calculatedPace * 0.15) + (calculatedPassing * 0.10);
            } else { // Goalkeeper
                baseOverall = (player.goalkeeping_diving + player.goalkeeping_handling + player.goalkeeping_kicking + player.goalkeeping_positioning + player.goalkeeping_reflexes) / 5;
            }

            const finalOverall = Math.min(99, Math.max(40, Math.round(baseOverall)));

            // 3. Peak Potential prediction calculated using LINEAR REGRESSION weights from model_coefficients.json
            let lrScore = MODEL_WEIGHTS.intercept;
            lrScore += player.age * MODEL_WEIGHTS.coefficients.age;
            lrScore += player.height_cm * MODEL_WEIGHTS.coefficients.height_cm;
            lrScore += player.weight_kg * MODEL_WEIGHTS.coefficients.weight_kg;
            lrScore += calculatedPace * MODEL_WEIGHTS.coefficients.movement_sprint_speed;
            lrScore += player.power_stamina * MODEL_WEIGHTS.coefficients.power_stamina;
            lrScore += player.power_strength * MODEL_WEIGHTS.coefficients.power_strength;
            lrScore += player.movement_balance * MODEL_WEIGHTS.coefficients.movement_balance;
            lrScore += player.attacking_crossing * MODEL_WEIGHTS.coefficients.attacking_crossing;
            lrScore += player.attacking_finishing * MODEL_WEIGHTS.coefficients.attacking_finishing;
            lrScore += player.skill_dribbling * MODEL_WEIGHTS.coefficients.skill_dribbling;
            lrScore += player.skill_ball_control * MODEL_WEIGHTS.coefficients.skill_ball_control;
            lrScore += calculatedDefending * MODEL_WEIGHTS.coefficients.defending;

            // Potential is bounded between overall and 99
            const finalPotential = Math.min(99, Math.max(finalOverall, Math.round(lrScore)));

            // 4. Calculate Market Value (Exponential soccer pricing model)
            const overallFactor = Math.pow(1.16, finalOverall - 40);
            const potentialMultiplier = Math.pow(1.05, finalPotential - finalOverall);
            let ageMultiplier = 1.0;
            if (player.age < 21) ageMultiplier = 1.35; // Prodigy premium
            else if (player.age > 30) ageMultiplier = Math.max(0.1, 1 - (player.age - 30) * 0.08); // Decline depreciation

            const finalValue = Math.round(overallFactor * potentialMultiplier * ageMultiplier * 45000);
            const finalWage = Math.round(finalOverall * finalOverall * 0.05 * ageMultiplier * 60) + Math.round(finalValue * 0.0015);
            const finalReleaseClause = Math.round(finalValue * 1.85);

            // 5. Position Suitability Grid calculation (not used directly but kept for completeness)
            // 6. Tactical Blueprint dynamic points (simplified for brevity, but original logic can be added)
            const guidancePointsEn = [];
            const guidancePointsAr = [];

            if (calculatedPace < 75) {
                guidancePointsEn.push("Prioritize high-intensity sprint training and rapid directional interval runs.");
                guidancePointsAr.push("امنح الأولوية لتمارين انطلاق السرعة القصوى وتمارين التحول السريع للاتجاه.");
            } else {
                guidancePointsEn.push("Pace is elite. Focus on technical ball preservation at top velocity.");
                guidancePointsAr.push("السرعة ممتازة. ركز على ترويض الكرة والحفاظ عليها تحت الدوران الأقصى.");
            }

            if (calculatedShooting < 72) {
                guidancePointsEn.push("Focus on penalty box finishing situations and angled volley drills.");
                guidancePointsAr.push("ركز على تمارين تسديد الكرات من داخل منطقة الجزاء والتسديد المباشر من الوضع الطائر.");
            } else {
                guidancePointsEn.push("Exceptional execution. Train set-piece curve and penalty variations.");
                guidancePointsAr.push("إنهاء هجومي فائق. ركز على التدريب على الركلات الحرة المنحنية وركلات الجزاء.");
            }

            if (calculatedPassing < 75) {
                guidancePointsEn.push("Execute repetitive short-distance triangles and tactical diagonal long passing.");
                guidancePointsAr.push("كثف التدرب على التمريرات القصيرة السريعة والكرات القطرية الطويلة.");
            }

            if (calculatedDefending < 60) {
                guidancePointsEn.push("Enhance defensive interception positioning awareness and slide tackle recovery timing.");
                guidancePointsAr.push("حسن الوعي التكتيكي بقطع التمريرات وتوقيت التدخلات الأرضية المستحوذة.");
            } else {
                guidancePointsEn.push("Defensive metrics are superior. Ideal candidate for defensive build-up systems.");
                guidancePointsAr.push("خصائص قطع الكرات فائقة. مرشح ممتاز لبناء الهجمات المنظمة من الخلف.");
            }

            return {
                pace: calculatedPace,
                shooting: calculatedShooting,
                passing: calculatedPassing,
                dribbling: calculatedDribbling,
                defending: calculatedDefending,
                physic: calculatedPhysic,
                overall: finalOverall,
                potential: finalPotential,
                value: finalValue,
                wage: finalWage,
                releaseClause: finalReleaseClause,
                suitabilities: [],
                guidancePointsEn,
                guidancePointsAr
            };
        }

        // Career Trend Line coordinates calculations
        function getLineCoordinates(currentAge, currentOverall, potentialVal) {
            const points = [];
            const minAge = 16;
            const maxAge = 30;
            const graphWidth = 320;
            const graphHeight = 120;

            for (let age = minAge; age <= maxAge; age++) {
                let rating = currentOverall;
                if (age < currentAge) {
                    rating = Math.max(45, currentOverall - (currentAge - age) * 2.2);
                } else if (age > currentAge) {
                    const yearsPassed = age - currentAge;
                    const totalGrowthWindow = Math.max(1, 26 - currentAge);
                    const ratio = Math.min(1.0, yearsPassed / totalGrowthWindow);
                    const currentDifference = potentialVal - currentOverall;
                    const developedGrowth = currentDifference * Math.sin(ratio * (Math.PI / 2));
                    rating = Math.min(potentialVal, Math.round(currentOverall + developedGrowth));

                    if (age > 28) {
                        rating = Math.max(50, rating - (age - 28) * 1.2);
                    }
                }

                const xPercent = (age - minAge) / (maxAge - minAge);
                const x = xPercent * graphWidth;
                const normRating = (rating - 40) / 60; // Scale 40 to 100 overall
                const y = graphHeight - (normRating * graphHeight);

                points.push({ age, rating: Math.round(rating), x, y });
            }
            return points;
        }

        function setView(viewName) {
            state.activeView = viewName;

            // Toggle view visibility
            document.getElementById('view-welcome').classList.toggle('hidden', viewName !== 'welcome');
            document.getElementById('view-scout').classList.toggle('hidden', viewName !== 'scout');
            document.getElementById('view-compare').classList.toggle('hidden', viewName !== 'compare');
            document.getElementById('view-scouted').classList.toggle('hidden', viewName !== 'scouted');

            // Reset navigation highlight styling
            const links = [
                { id: 'nav-library-btn', view: 'welcome' },
                { id: 'nav-analyzer-btn', view: 'scout' },
                { id: 'nav-compare-btn', view: 'compare' },
                { id: 'nav-scouted-btn', view: 'scouted' }
            ];

            links.forEach(link => {
                const el = document.getElementById(link.id);
                if (el) {
                    if (link.view === viewName) {
                        el.classList.add('text-amber-400', 'border-b-2', 'border-amber-400', 'pb-1');
                    } else {
                        el.classList.remove('text-amber-400', 'border-b-2', 'border-amber-400', 'pb-1');
                    }
                }
            });

            // If switching to scouted view, refresh the profiles list
            if (viewName === 'scouted') {
                renderScoutedView();
            } else if (viewName === 'welcome') {
                renderLibrary();
            } else if (viewName === 'compare') {
                renderCompare();
            } else if (viewName === 'scout') {
                updateCalculatedDashboard();
            }

            window.scrollTo({ top: 0, behavior: 'smooth' });
        }

        // Rendering Library View (Tab 1) with Pagination
        function renderLibrary() {
            const grid = document.getElementById('players-grid');
            grid.innerHTML = '';

            // Filter players based on state
            const filtered = PRELOADED_PLAYERS.filter(p => {
                const matchSearch = p.long_name.toLowerCase().includes(state.searchQuery.toLowerCase()) ||
                    p.club_name.toLowerCase().includes(state.searchQuery.toLowerCase()) ||
                    p.nationality_name.toLowerCase().includes(state.searchQuery.toLowerCase());

                const matchPos = state.selectedPositionFilter === 'All' ||
                    p.player_positions.toLowerCase().includes(state.selectedPositionFilter.toLowerCase());

                return matchSearch && matchPos;
            });

            // Update match count meta
            document.getElementById('match-count-meta').textContent = `${filtered.length} ${msg("players matching search criteria")}`;

            // Paging math
            const totalPages = Math.ceil(filtered.length / state.itemsPerPage) || 1;
            if (state.currentPage > totalPages) {
                state.currentPage = totalPages;
            }
            const startIdx = (state.currentPage - 1) * state.itemsPerPage;
            const paginatedItems = filtered.slice(startIdx, startIdx + state.itemsPerPage);

            // Build grid player items
            paginatedItems.forEach(player => {
                const calculated = calculateLiveStats(player);
                const valMillion = (calculated.value / 1000000).toFixed(1);

                const cardHtml = `
                    <div class="group relative rounded-2xl border border-purple-950 bg-[#09071c]/45 hover:border-purple-500/30 transition-all duration-300 overflow-hidden flex flex-col justify-between shadow-xl">
                        <!-- Card Header -->
                        <div class="p-5 border-b border-purple-950/30 bg-[#0c0926]/40 flex items-center justify-between">
                            <div class="flex items-center gap-3">
                                <div class="w-12 h-12 rounded-xl bg-purple-950/60 border border-purple-900/40 flex flex-col items-center justify-center font-sans">
                                    <span class="text-xl font-black text-amber-400 leading-none">${calculated.overall}</span>
                                    <span class="text-[8px] text-slate-400 font-bold uppercase tracking-widest">OVR</span>
                                </div>
                                <div>
                                    <h3 class="font-bold text-white group-hover:text-amber-400 transition-colors">${player.short_name}</h3>
                                    <span class="text-xs text-amber-500/80 font-bold tracking-wider">${player.player_positions}</span>
                                </div>
                            </div>
                            <div class="text-right">
                                <span class="text-[10px] text-slate-400 font-bold uppercase tracking-wider block">${player.club_name}</span>
                                <span class="text-xs font-bold text-slate-300">${player.nationality_name}</span>
                            </div>
                        </div>

                        <!-- Card Core Physical/Technical ratings -->
                        <div class="p-5 grid grid-cols-6 gap-2 text-center bg-purple-950/5">
                            <div class="p-1.5 rounded bg-purple-950/20 border border-purple-900/10">
                                <span class="block text-[9px] text-slate-400 font-bold font-mono">PAC</span>
                                <span class="text-xs font-black text-white">${calculated.pace}</span>
                            </div>
                            <div class="p-1.5 rounded bg-purple-950/20 border border-purple-900/10">
                                <span class="block text-[9px] text-slate-400 font-bold font-mono">SHO</span>
                                <span class="text-xs font-black text-white">${calculated.shooting}</span>
                            </div>
                            <div class="p-1.5 rounded bg-purple-950/20 border border-purple-900/10">
                                <span class="block text-[9px] text-slate-400 font-bold font-mono">PAS</span>
                                <span class="text-xs font-black text-white">${calculated.passing}</span>
                            </div>
                            <div class="p-1.5 rounded bg-purple-950/20 border border-purple-900/10">
                                <span class="block text-[9px] text-slate-400 font-bold font-mono">DRI</span>
                                <span class="text-xs font-black text-white">${calculated.dribbling}</span>
                            </div>
                            <div class="p-1.5 rounded bg-purple-950/20 border border-purple-900/10">
                                <span class="block text-[9px] text-slate-400 font-bold font-mono">DEF</span>
                                <span class="text-xs font-black text-white">${calculated.defending}</span>
                            </div>
                            <div class="p-1.5 rounded bg-purple-950/20 border border-purple-900/10">
                                <span class="block text-[9px] text-slate-400 font-bold font-mono">PHY</span>
                                <span class="text-xs font-black text-white">${calculated.physic}</span>
                            </div>
                        </div>

                        <!-- Card Metadata Ratings -->
                        <div class="px-5 py-4 text-xs space-y-2 text-slate-300 border-t border-purple-950/20">
                            <div class="flex justify-between">
                                <span>${msg("Expected Peak potential:")}</span>
                                <span class="font-extrabold text-teal-400">${calculated.potential} POT</span>
                            </div>
                            <div class="flex justify-between">
                                <span>${msg("Estimated Market Value:")}</span>
                                <span class="font-bold text-amber-400">€${valMillion}M</span>
                            </div>
                            <div class="flex justify-between">
                                <span>${msg("Preferred Foot / Skills:")}</span>
                                <span>${msg(player.preferred_foot)} • ${player.skill_moves}★</span>
                            </div>
                        </div>

                        <!-- Action Panel -->
                        <div class="p-5 border-t border-purple-950/40 bg-[#080617] flex gap-2">
                            <button onclick="loadPlayerToScout(${player.player_id})" class="flex-1 py-2 text-xs font-bold rounded-lg border border-purple-900 bg-purple-950/10 hover:bg-purple-950/40 text-slate-200 hover:text-white transition cursor-pointer text-center">
                                ${msg("Load into Scout Analyzer")}
                            </button>
                            <button onclick="selectForComparison(${player.player_id})" class="px-3.5 py-2 text-xs font-bold rounded-lg bg-purple-900/30 border border-purple-700/40 hover:bg-purple-800/40 text-amber-400 cursor-pointer text-center" title="${msg("Select for Comparison")}">
                                <i data-lucide="repeat" class="w-4 h-4 mx-auto"></i>
                            </button>
                        </div>
                    </div>
                `;
                grid.insertAdjacentHTML('beforeend', cardHtml);
            });

            // Render pagination controls
            const pagContainer = document.getElementById('pagination-container');
            pagContainer.innerHTML = '';

            if (totalPages > 1) {
                const prevDisabled = state.currentPage === 1 ? 'disabled opacity-40 cursor-not-allowed' : 'cursor-pointer hover:bg-purple-950/60';
                const nextDisabled = state.currentPage === totalPages ? 'disabled opacity-40 cursor-not-allowed' : 'cursor-pointer hover:bg-purple-950/60';

                const prevBtn = `<button onclick="changeLibraryPage(-1)" ${state.currentPage === 1 ? 'disabled' : ''} class="px-4 py-2 text-xs font-bold rounded-xl border border-purple-900/40 bg-purple-950/20 text-slate-300 transition ${prevDisabled}">${msg("Previous")}</button>`;
                const nextBtn = `<button onclick="changeLibraryPage(1)" ${state.currentPage === totalPages ? 'disabled' : ''} class="px-4 py-2 text-xs font-bold rounded-xl border border-purple-900/40 bg-purple-950/20 text-slate-300 transition ${nextDisabled}">${msg("Next")}</button>`;

                const pageMeta = `<span class="text-xs font-semibold text-slate-400 font-sans">${msg("Page")} ${state.currentPage} ${msg("of")} ${totalPages}</span>`;

                pagContainer.innerHTML = `${prevBtn}${pageMeta}${nextBtn}`;
            }

            lucide.createIcons();
        }

        // Pagination page change helper
        window.changeLibraryPage = function (delta) {
            state.currentPage += delta;
            renderLibrary();
            window.scrollTo({ top: 400, behavior: 'smooth' });
        };

        // Select for quick comparison action
        window.selectForComparison = function (id) {
            state.comparePlayerIdA = id;
            setView('compare');
        };

        // Load templates into Scout tuner Workspace
        window.loadPlayerToScout = function (id) {
            const player = PRELOADED_PLAYERS.find(p => p.player_id === id);
            if (player) {
                state.scoutedPlayer = { ...player };
                // Force rebuild since the player has changed
                initScoutInputsDOM(true);
                setView('scout');
            }
        };

        // Track which player id the form was last built for, to avoid rebuilding unnecessarily
        let _scoutFormBuiltForId = null;

        // Create inputs and sliders in the DOM exactly once to preserve typing focus & smooth sliding
        function initScoutInputsDOM(force = false) {
            // Skip rebuild if the same player is already loaded (preserves typing focus)
            if (!force && _scoutFormBuiltForId === state.scoutedPlayer.player_id) {
                updateCalculatedDashboard();
                return;
            }
            _scoutFormBuiltForId = state.scoutedPlayer.player_id;
            const bioGrid = document.getElementById('bio-inputs-grid');
            const p = state.scoutedPlayer;

            // 1. Build bio inputs
            bioGrid.innerHTML = `
                <div class="space-y-1.5">
                    <label class="text-xs text-slate-400 font-bold">${msg("Player Name / Alias")}</label>
                    <input type="text" data-key="long_name" value="${p.long_name}" class="w-full bg-purple-950/15 border border-purple-900/40 rounded-lg px-3 py-2 text-xs text-white focus:border-amber-400/80 focus:outline-none" />
                </div>
                <div class="space-y-1.5">
                    <label class="text-xs text-slate-400 font-bold">${msg("Current Age (15-40 Yrs)")}</label>
                    <input type="text" inputmode="numeric" pattern="[0-9]*" data-key="age" value="${p.age}" class="w-full bg-purple-950/15 border border-purple-900/40 rounded-lg px-3 py-2 text-xs text-white font-mono focus:border-amber-400/80 focus:outline-none" />
                </div>
                <div class="space-y-1.5">
                    <label class="text-xs text-slate-400 font-bold">${msg("Preferred Foot")}</label>
                    <select data-key="preferred_foot" class="w-full bg-[#0a0721] border border-purple-900/40 rounded-lg px-3 py-2 text-xs text-white focus:outline-none">
                        <option value="Right" ${p.preferred_foot === 'Right' ? 'selected' : ''}>${msg("Right")}</option>
                        <option value="Left" ${p.preferred_foot === 'Left' ? 'selected' : ''}>${msg("Left")}</option>
                    </select>
                </div>
                <div class="space-y-1.5">
                    <label class="text-xs text-slate-400 font-bold">${msg("Height (cm)")}</label>
                    <input type="text" inputmode="numeric" pattern="[0-9]*" data-key="height_cm" value="${p.height_cm}" class="w-full bg-purple-950/15 border border-purple-900/40 rounded-lg px-3 py-2 text-xs text-white font-mono focus:border-amber-400/80 focus:outline-none" />
                </div>
                <div class="space-y-1.5">
                    <label class="text-xs text-slate-400 font-bold">${msg("Weight (kg)")}</label>
                    <input type="text" inputmode="numeric" pattern="[0-9]*" data-key="weight_kg" value="${p.weight_kg}" class="w-full bg-purple-950/15 border border-purple-900/40 rounded-lg px-3 py-2 text-xs text-white font-mono focus:border-amber-400/80 focus:outline-none" />
                </div>
                <div class="space-y-1.5">
                    <label class="text-xs text-slate-400 font-bold">${msg("International Reputation")}</label>
                    <select data-key="international_reputation" class="w-full bg-[#0a0721] border border-purple-900/40 rounded-lg px-3 py-2 text-xs text-white focus:outline-none">
                        ${[1, 2, 3, 4, 5].map(star => `<option value="${star}" ${p.international_reputation === star ? 'selected' : ''}>${star} ★</option>`).join('')}
                    </select>
                </div>
                <div class="space-y-1.5">
                    <label class="text-xs text-slate-400 font-bold">${msg("Nationality_name")}</label>
                    <input type="text" data-key="nationality_name" value="${p.nationality_name}" class="w-full bg-purple-950/15 border border-purple-900/40 rounded-lg px-3 py-2 text-xs text-white focus:border-amber-400/80 focus:outline-none" />
                </div>
                <div class="space-y-1.5">
                    <label class="text-xs text-slate-400 font-bold">${msg("Club Name")}</label>
                    <input type="text" data-key="club_name" value="${p.club_name}" class="w-full bg-purple-950/15 border border-purple-900/40 rounded-lg px-3 py-2 text-xs text-white focus:border-amber-400/80 focus:outline-none" />
                </div>
                <div class="space-y-1.5">
                    <label class="text-xs text-slate-400 font-bold">${msg("Target Position Group")}</label>
                    <select data-key="player_positions" class="w-full bg-[#0a0721] border border-purple-900/40 rounded-lg px-3 py-2 text-xs text-white uppercase font-black tracking-wide focus:outline-none">
                        <option value="ST" ${p.player_positions.startsWith('ST') ? 'selected' : ''}>ST (${msg("Striker")})</option>
                        <option value="CAM" ${p.player_positions.startsWith('CAM') ? 'selected' : ''}>CAM (${msg("Attacking Midfielder")})</option>
                        <option value="CM" ${p.player_positions.startsWith('CM') ? 'selected' : ''}>CM (${msg("Central Midfielder")})</option>
                        <option value="CDM" ${p.player_positions.startsWith('CDM') ? 'selected' : ''}>CDM (${msg("Defensive Midfielder")})</option>
                        <option value="CB" ${p.player_positions.startsWith('CB') ? 'selected' : ''}>CB (${msg("Central Guard")})</option>
                        <option value="RW" ${p.player_positions.startsWith('RW') ? 'selected' : ''}>RW (${msg("Winger Right")})</option>
                    </select>
                </div>
            `;

            // 2. Build sliders structure
            const slidersContainer = document.getElementById('attribute-sliders-container');
            const sliderGroups = [
                {
                    title: msg("Movement & Power attributes"),
                    colorClass: "text-amber-500",
                    sliders: [
                        { key: 'movement_acceleration', label: msg("movement_acceleration") },
                        { key: 'movement_sprint_speed', label: msg("movement_sprint_speed") },
                        { key: 'power_stamina', label: msg("power_stamina") },
                        { key: 'power_strength', label: msg("power_strength") }
                    ]
                },
                {
                    title: msg("Attacking & Skill Attributes"),
                    colorClass: "text-indigo-400",
                    sliders: [
                        { key: 'attacking_finishing', label: msg("attacking_finishing") },
                        { key: 'skill_ball_control', label: msg("skill_ball_control") },
                        { key: 'attacking_short_passing', label: msg("attacking_short_passing") },
                        { key: 'skill_long_passing', label: msg("skill_long_passing") },
                        { key: 'power_shot_power', label: msg("power_shot_power") },
                        { key: 'mentality_vision', label: msg("mentality_vision") }
                    ]
                },
                {
                    title: msg("Defensive Guard Attributes"),
                    colorClass: "text-teal-400",
                    sliders: [
                        { key: 'defending_marking_awareness', label: msg("defending_marking_awareness") },
                        { key: 'defending_standing_tackle', label: msg("defending_standing_tackle") },
                        { key: 'defending_sliding_tackle', label: msg("defending_sliding_tackle") },
                        { key: 'mentality_aggression', label: msg("mentality_aggression") }
                    ]
                }
            ];

            slidersContainer.innerHTML = '';
            sliderGroups.forEach(grp => {
                let html = `
                    <div class="space-y-4 pt-4 first:pt-0 border-t first:border-t-0 border-purple-950/30">
                        <h4 class="text-xs font-bold ${grp.colorClass} uppercase tracking-widest">${grp.title}</h4>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                `;

                grp.sliders.forEach(slider => {
                    const value = p[slider.key];
                    const accentColor = grp.colorClass.includes('amber') ? 'accent-amber-400' : (grp.colorClass.includes('indigo') ? 'accent-indigo-400' : 'accent-teal-400');
                    html += `
                        <div class="space-y-1.5">
                            <div class="flex justify-between text-xs text-slate-300">
                                <span class="font-mono">${slider.label}</span>
                                <span class="font-bold font-mono ${grp.colorClass}" id="val-display-${slider.key}">${value}</span>
                            </div>
                            <input type="range" min="30" max="99" data-key="${slider.key}" value="${value}" class="w-full ${accentColor} bg-purple-950/30 cursor-pointer" />
                        </div>
                    `;
                });

                html += `</div></div>`;
                slidersContainer.insertAdjacentHTML('beforeend', html);
            });
        }

        // Attach event delegation listeners to inputs so they do not lose focus on keypress/drag
        document.getElementById('bio-inputs-grid').addEventListener('input', (e) => {
            const key = e.target.dataset.key;
            if (key) {
                let val = e.target.value;
                if (e.target.tagName === 'SELECT') {
                    // Selects: always parse to number for numeric keys
                    if (key === 'international_reputation') val = Number(val);
                } else if (e.target.inputMode === 'numeric' || e.target.type === 'text') {
                    // Free-text numeric inputs: only update state when value is a valid number
                    if (key === 'age' || key === 'height_cm' || key === 'weight_kg') {
                        const parsed = parseInt(val, 10);
                        if (!isNaN(parsed) && val.trim() !== '' && !val.endsWith('.')) {
                            val = parsed;
                        } else {
                            // Intermediate state (e.g. user just typed "1" towards "17") — update display only
                            return;
                        }
                    }
                }
                state.scoutedPlayer[key] = val;
                updateCalculatedDashboard();
            }
        });

        document.getElementById('attribute-sliders-container').addEventListener('input', (e) => {
            const key = e.target.dataset.key;
            if (key) {
                const val = Number(e.target.value);
                state.scoutedPlayer[key] = val;

                // Update numerical bubble indicator next to the slider
                const lbl = document.getElementById(`val-display-${key}`);
                if (lbl) {
                    lbl.textContent = val;
                }
                updateCalculatedDashboard();
            }
        });

        // Update calculated dashboard details on change without rebuilding inputs elements
        function updateCalculatedDashboard() {
            const p = state.scoutedPlayer;
            const calc = calculateLiveStats(p);

            // Update OVR/POT stats boxes
            document.getElementById('calc-val-ovr').textContent = calc.overall;
            document.getElementById('calc-val-pot').textContent = calc.potential;

            // Rec text recommendation
            const recVal = calc.potential >= 90 ? msg("Elite Target (Class A)") : (calc.potential >= 80 ? msg("Highly Recommended Target") : msg("Developmental Candidate"));
            document.getElementById('calc-val-rec').textContent = recVal;

            const recEl = document.getElementById('calc-val-rec');
            recEl.className = "font-extrabold text-right " + (calc.potential >= 90 ? "text-amber-300" : (calc.potential >= 80 ? "text-teal-400" : "text-slate-400"));

            // Economic card values
            document.getElementById('calc-val-mval').textContent = calc.value >= 1000000 ? `€${(calc.value / 1000000).toFixed(2)}M` : `€${(calc.value / 1000).toFixed(0)}k`;
            document.getElementById('calc-val-wage').textContent = `€${(calc.wage / 1000).toFixed(1)}k`;
            document.getElementById('calc-val-release').textContent = calc.releaseClause >= 1000000 ? `€${(calc.releaseClause / 1000000).toFixed(2)}M` : `€${(calc.releaseClause / 1000).toFixed(0)}k`;

            // Draw Radar SVG
            const radarContainer = document.getElementById('radar-chart-container');
            const ratings = [calc.pace, calc.shooting, calc.passing, calc.dribbling, calc.defending, calc.physic];
            const labels = ["PAC", "SHO", "PAS", "DRI", "DEF", "PHY"];
            const cx = 120, cy = 120;

            let polygonsHtml = '';
            [100, 75, 50, 25].forEach(level => {
                const r = 80 * (level / 100);
                const points = [];
                for (let i = 0; i < 6; i++) {
                    const angle = (i * 2 * Math.PI) / 6 - Math.PI / 2;
                    points.push(`${cx + r * Math.cos(angle)},${cy + r * Math.sin(angle)}`);
                }
                polygonsHtml += `<polygon points="${points.join(' ')}" fill="none" stroke="#5e4b8a" stroke-width="0.5" ${level === 25 ? 'stroke-dasharray="2,2"' : ''} />`;
            });

            let spokesHtml = '';
            for (let i = 0; i < 6; i++) {
                const angle = (i * 2 * Math.PI) / 6 - Math.PI / 2;
                const endX = cx + 80 * Math.cos(angle);
                const endY = cy + 80 * Math.sin(angle);
                spokesHtml += `<line x1="${cx}" y1="${cy}" x2="${endX}" y2="${endY}" stroke="#5e4b8a" stroke-width="0.5" />`;
            }

            const pointsCoords = ratings.map((score, i) => {
                const angle = (i * 2 * Math.PI) / 6 - Math.PI / 2;
                const r = 80 * (score / 100);
                return { x: cx + r * Math.cos(angle), y: cy + r * Math.sin(angle) };
            });
            const polyString = pointsCoords.map(c => `${c.x},${c.y}`).join(' ');
            const statPolygon = `<polygon points="${polyString}" fill="rgba(245, 158, 11, 0.25)" stroke="#f59e0b" stroke-width="1.5" />`;
            const dotsHtml = pointsCoords.map(c => `<circle cx="${c.x}" cy="${c.y}" r="3" fill="#ffffff" stroke="#f59e0b" stroke-width="1" />`).join('');

            const labelsHtml = labels.map((l, i) => {
                const angle = (i * 2 * Math.PI) / 6 - Math.PI / 2;
                const x = cx + 95 * Math.cos(angle);
                const y = cy + 95 * Math.sin(angle);
                return `<text x="${x}" y="${y + 3}" fill="#9ca3af" font-size="9" font-weight="bold" font-family="monospace" text-anchor="middle">${l}</text>`;
            }).join('');

            radarContainer.innerHTML = `
                <svg class="w-full h-full" viewBox="0 0 240 240">
                    ${polygonsHtml}
                    ${spokesHtml}
                    ${statPolygon}
                    ${dotsHtml}
                    ${labelsHtml}
                </svg>
            `;

            // Draw Trend SVG Line
            const trendContainer = document.getElementById('trend-chart-container');
            const activeLinePoints = getLineCoordinates(p.age, calc.overall, calc.potential);

            let gridYHtml = '';
            [40, 60, 80, 100].forEach(v => {
                const y = 120 - ((v - 40) / 60) * 120;
                gridYHtml += `
                    <g>
                        <line x1="0" y1="${y}" x2="320" y2="${y}" stroke="#321e5a" stroke-width="0.5" stroke-dasharray="3,3" />
                        <text x="-5" y="${y + 3}" fill="#6b7280" font-size="8" text-anchor="end">${v}</text>
                    </g>
                `;
            });

            let gridXHtml = '';
            [16, 20, 24, 28, 30].forEach(ageVal => {
                const x = ((ageVal - 16) / 14) * 320;
                gridXHtml += `<text x="${x}" y="132" fill="#6b7280" font-size="8" text-anchor="middle">${ageVal}yrs</text>`;
            });

            const pathString = activeLinePoints.map((pt, i) => `${i === 0 ? 'M' : 'L'} ${pt.x} ${pt.y}`).join(' ');
            const trendPath = `<path d="${pathString}" fill="none" stroke="#22c55e" stroke-width="2.5" />`;

            const pointsHtml = activeLinePoints.map((pt, idx) => {
                const isCurrentAge = pt.age === p.age;
                const marker = `<circle cx="${pt.x}" cy="${pt.y}" r="${isCurrentAge ? '5' : '2'}" fill="${isCurrentAge ? '#f59e0b' : '#22c55e'}" />`;
                const text = isCurrentAge ? `<text x="${pt.x}" y="${pt.y - 8}" fill="#ffffff" font-size="9" font-weight="bold" text-anchor="middle">${pt.rating}</text>` : '';
                return `<g>${marker}${text}</g>`;
            }).join('');

            trendContainer.innerHTML = `
                <svg class="w-full h-full overflow-visible" viewBox="-10 0 340 135">
                    ${gridYHtml}
                    ${gridXHtml}
                    ${trendPath}
                    ${pointsHtml}
                </svg>
            `;

            // Draw Blueprints advice
            const adviceList = document.getElementById('advice-list');
            adviceList.innerHTML = '';
            const activeAdvice = state.isLtr ? calc.guidancePointsEn : calc.guidancePointsAr;

            activeAdvice.forEach(adv => {
                adviceList.insertAdjacentHTML('beforeend', `
                    <li class="flex gap-2.5 items-start">
                        <span class="w-1.5 h-1.5 rounded-full bg-amber-400 mt-1.5 shrink-0"></span>
                        <span>${adv}</span>
                    </li>
                `);
            });

            const finalNoteEn = `Calibrated attributes: Weak Foot rating set to ${p.weak_foot}★ and Skill Moves set to ${p.skill_moves}★. Ideal for team schemes matching ${p.work_rate} work rates.`;
            const finalNoteAr = `الهيكل التدريبي المعتمد: تقييم القدم الضعيفة الحالي ${p.weak_foot}★ وتقييم حركات المهارة للتحايل هو ${p.skill_moves}★. مثالي للخطط المتوافقة مع معدل المجهود ${p.work_rate}.`;
            adviceList.insertAdjacentHTML('beforeend', `
                <li class="flex gap-2.5 items-start">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 mt-1.5 shrink-0"></span>
                    <span>${state.isLtr ? finalNoteEn : finalNoteAr}</span>
                </li>
            `);
        }

        // Render Compare View (Tab 3)
        function renderCompare() {
            const compSelectA = document.getElementById('compare-select-a');
            const compSelectB = document.getElementById('compare-select-b');

            // Populate options list if empty
            if (compSelectA.options.length === 0) {
                PRELOADED_PLAYERS.forEach(p => {
                    const optA = new Option(`${p.long_name} (${p.overall} OVR - ${p.club_name})`, p.player_id);
                    const optB = new Option(`${p.long_name} (${p.overall} OVR - ${p.club_name})`, p.player_id);
                    compSelectA.add(optA);
                    compSelectB.add(optB);
                });
            }

            // Set selected ids
            compSelectA.value = state.comparePlayerIdA;
            compSelectB.value = state.comparePlayerIdB;

            const compA = PRELOADED_PLAYERS.find(p => p.player_id === state.comparePlayerIdA) || PRELOADED_PLAYERS[0];
            const compB = PRELOADED_PLAYERS.find(p => p.player_id === state.comparePlayerIdB) || PRELOADED_PLAYERS[1];

            const calcA = calculateLiveStats(compA);
            const calcB = calculateLiveStats(compB);

            // Populate Summaries cards
            document.getElementById('compare-summary-card-a').innerHTML = `
                <div class="flex justify-between text-xs text-slate-300">
                    <span class="font-extrabold text-[#f59e0b]">${compA.long_name}</span>
                    <span>OVR: <strong class="text-white font-sans text-sm">${calcA.overall}</strong></span>
                </div>
                <div class="flex justify-between text-[11px] text-slate-400 mt-1">
                    <span>${compA.nationality_name} • ${compA.club_name}</span>
                    <span>Value: <strong class="text-white">€${(calcA.value / 1000000).toFixed(1)}M</strong></span>
                </div>
            `;

            document.getElementById('compare-summary-card-b').innerHTML = `
                <div class="flex justify-between text-xs text-slate-300">
                    <span class="font-extrabold text-teal-400">${compB.long_name}</span>
                    <span>OVR: <strong class="text-white font-sans text-sm">${calcB.overall}</strong></span>
                </div>
                <div class="flex justify-between text-[11px] text-slate-400 mt-1">
                    <span>${compB.nationality_name} • ${compB.club_name}</span>
                    <span>Value: <strong class="text-white">€${(calcB.value / 1000000).toFixed(1)}M</strong></span>
                </div>
            `;

            // Helper to build bar row
            const makeBarRow = (label, valA, valB) => {
                const isABigger = valA >= valB;
                const isBBigger = valB >= valA;
                const wA = `${valA}%`;
                const wB = `${valB}%`;
                return `
                    <div class="space-y-2 border-b border-purple-950/20 py-3">
                        <div class="flex items-center justify-between text-xs font-bold text-slate-300">
                            <span class="text-amber-400 font-mono text-sm w-12 text-left">${valA}</span>
                            <span>${label}</span>
                            <span class="text-teal-400 font-mono text-sm w-12 text-right">${valB}</span>
                        </div>
                        <div class="grid grid-cols-2 gap-4">
                            <div class="w-full bg-purple-950/30 h-2.5 rounded-full relative overflow-hidden flex justify-end">
                                <div style="width: ${wA}" class="h-full rounded-full transition-all duration-300 ${isABigger ? 'bg-amber-400' : 'bg-slate-600/60'}"></div>
                            </div>
                            <div class="w-full bg-purple-950/30 h-2.5 rounded-full relative overflow-hidden">
                                <div style="width: ${wB}" class="h-full rounded-full transition-all duration-300 ${isBBigger ? 'bg-teal-400' : 'bg-slate-600/60'}"></div>
                            </div>
                        </div>
                    </div>
                `;
            };

            // Populate face-off progress bars
            const barsList = document.getElementById('compare-bars-list');
            barsList.innerHTML = `
                ${makeBarRow(msg("Overall Performance Capability (OVR)"), calcA.overall, calcB.overall)}
                ${makeBarRow(msg("Peak Training Outlook (POT)"), calcA.potential, calcB.potential)}
                ${makeBarRow(msg("Movement Burst Speed (PACE)"), calcA.pace, calcB.pace)}
                ${makeBarRow(msg("Shooting & Finishing Matrix"), calcA.shooting, calcB.shooting)}
                ${makeBarRow(msg("Passing & Direct Assists"), calcA.passing, calcB.passing)}
                ${makeBarRow(msg("Dribbling Agile Dexterity"), calcA.dribbling, calcB.dribbling)}
                ${makeBarRow(msg("Defending & Tackles Strength"), calcA.defending, calcB.defending)}
                ${makeBarRow(msg("Physical stamina power"), calcA.physic, calcB.physic)}
                ${makeBarRow(msg("Skill Ball Control under Pressure"), compA.skill_ball_control, compB.skill_ball_control)}
                ${makeBarRow(msg("Attacking short passing precision"), compA.attacking_short_passing, compB.attacking_short_passing)}
                ${makeBarRow(msg("Finishing efficiency ratio"), compA.attacking_finishing, compB.attacking_finishing)}
                ${makeBarRow(msg("Shot Power power acceleration"), compA.power_shot_power, compB.power_shot_power)}
                ${makeBarRow(msg("Athletic total Stamina"), compA.power_stamina, compB.power_stamina)}
                ${makeBarRow(msg("Defending Marking accuracy (Awareness)"), compA.defending_marking_awareness, compB.defending_marking_awareness)}
            `;

            // Populate non-numeric traits comparison lists
            document.getElementById('compare-traits-a').innerHTML = `
                <h4 class="font-bold text-amber-400 block">${compA.short_name} ${msg("Unique Traits & Tags")}</h4>
                <p class="text-slate-300 leading-relaxed mt-2"><strong class="text-slate-400 uppercase font-mono block text-[10px]">${msg("Player tags:")}</strong> ${compA.player_tags || 'N/A'}</p>
                <p class="text-slate-300 leading-relaxed mt-2"><strong class="text-slate-400 uppercase font-mono block text-[10px]">${msg("Player traits:")}</strong> ${compA.player_traits || 'N/A'}</p>
            `;
            document.getElementById('compare-traits-b').innerHTML = `
                <h4 class="font-bold text-teal-400 block">${compB.short_name} ${msg("Unique Traits & Tags")}</h4>
                <p class="text-slate-300 leading-relaxed mt-2"><strong class="text-slate-400 uppercase font-mono block text-[10px]">${msg("Player tags:")}</strong> ${compB.player_tags || 'N/A'}</p>
                <p class="text-slate-300 leading-relaxed mt-2"><strong class="text-slate-400 uppercase font-mono block text-[10px]">${msg("Player traits:")}</strong> ${compB.player_traits || 'N/A'}</p>
            `;
        }

        // Render Scouted View (Tab 4) – loads profiles from DB and displays them
        async function renderScoutedView() {
            const container = document.getElementById('scouted-profiles-list');
            container.innerHTML = '<div class="text-center py-12 glass-panel rounded-2xl"><div class="animate-pulse text-slate-400">Loading scouted profiles...</div></div>';

            try {
                const response = await fetch('index.php?action=get_scouted_profiles&t=' + Date.now());
                const json = await response.json();

                if (!json.success) {
                    throw new Error(json.error || 'Failed to load profiles');
                }

                const profiles = json.data;
                state.scoutedProfiles = profiles;

                if (profiles.length === 0) {
                    container.innerHTML = `
                        <div class="text-center py-12 glass-panel rounded-2xl">
                            <p class="text-slate-400">${msg("No scouted profiles saved yet.")}</p>
                            <button id="nav-analyzer-btn" onclick="state.scoutedPlayer = getCustomPlayer(); initScoutInputsDOM(true); setView('scout');" class="mt-4 px-5 py-2 bg-amber-600 text-slate-950 rounded-xl text-sm font-bold">${msg("Scout Candidate")}</button>
                        </div>
                    `;
                    return;
                }

                let html = '';
                for (const profile of profiles) {
                    const savedDate = new Date(profile.saved_at).toLocaleString();
                    const valueFormatted = profile.calculated_value >= 1000000
                        ? `€${(profile.calculated_value / 1000000).toFixed(2)}M`
                        : `€${(profile.calculated_value / 1000).toFixed(0)}k`;

                    html += `
                        <div class="glass-panel rounded-2xl p-5 transition-all hover:bg-purple-950/30">
                            <div class="flex flex-wrap justify-between gap-4 border-b border-purple-950/30 pb-3 mb-3">
                                <div>
                                    <h3 class="font-bold text-lg">${escapeHtml(profile.long_name)}</h3>
                                    <p class="text-xs text-amber-400">${escapeHtml(profile.player_positions)} • ${escapeHtml(profile.club_name || 'Free Agent')}</p>
                                </div>
                                <div class="text-right text-xs text-slate-400">${msg("Saved:")} ${savedDate}</div>
                            </div>
                            <div class="grid grid-cols-2 md:grid-cols-4 gap-3 text-xs mb-4">
                                <div><span class="text-slate-400">${msg("Age")}</span> ${profile.age}</div>
                                <div><span class="text-slate-400">${msg("Height")}</span> ${profile.height_cm} cm</div>
                                <div><span class="text-slate-400">${msg("Weight")}</span> ${profile.weight_kg} kg</div>
                                <div><span class="text-slate-400">${msg("Preferred Foot")}</span> ${profile.preferred_foot}</div>
                                <div><span class="text-slate-400">${msg("Current Rating")}</span> <strong>${profile.calculated_overall}</strong></div>
                                <div><span class="text-slate-400">${msg("Ceiling POT:")}</span> <strong class="text-teal-400">${profile.calculated_potential}</strong></div>
                                <div><span class="text-slate-400">${msg("Est. Value:")}</span> ${valueFormatted}</div>
                            </div>
                            <div class="flex gap-3 justify-end">
                                <button onclick="loadScoutedToScout(${profile.id})" class="px-3 py-1.5 text-xs font-bold rounded-lg bg-purple-900/30 border border-purple-700/40 text-amber-400 hover:bg-purple-800/50">${msg("Tune")}</button>
                                <button onclick="exportScoutedPDF(${profile.id})" class="px-3 py-1.5 text-xs font-bold rounded-lg bg-indigo-950/40 border border-indigo-700/30 text-indigo-300 hover:bg-indigo-900/50">${msg("PDF")}</button>
                                <button onclick="deleteScoutedProfile(${profile.id})" class="px-3 py-1.5 text-xs font-bold rounded-lg bg-red-950/30 border border-red-800/30 text-red-400 hover:bg-red-900/40">${msg("Delete")}</button>
                            </div>
                        </div>
                    `;
                }
                container.innerHTML = html;
            } catch (err) {
                container.innerHTML = `<div class="text-center py-12 glass-panel rounded-2xl text-red-400">${msg("Error loading profiles:")} ${err.message}</div>`;
            }
            lucide.createIcons();
        }

        // Helper to escape HTML in profile data
        function escapeHtml(str) {
            if (!str) return '';
            return str.replace(/[&<>]/g, function (m) {
                if (m === '&') return '&amp;';
                if (m === '<') return '&lt;';
                if (m === '>') return '&gt;';
                return m;
            });
        }

        // Load a saved profile back into the Scout Analyzer
        window.loadScoutedToScout = function (profileId) {
            const profile = state.scoutedProfiles.find(p => p.id === profileId);
            if (!profile) return;

            // Merge the saved profile data into the scoutedPlayer state
            // We need to map the database columns back to the player object structure
            const mergedPlayer = {
                ...state.scoutedPlayer,
                player_id: profile.player_id,
                long_name: profile.long_name,
                short_name: profile.short_name,
                nationality_name: profile.nationality_name,
                club_name: profile.club_name,
                player_positions: profile.player_positions,
                preferred_foot: profile.preferred_foot,
                age: profile.age,
                height_cm: profile.height_cm,
                weight_kg: profile.weight_kg,
                international_reputation: profile.international_reputation,
                movement_acceleration: profile.movement_acceleration,
                movement_sprint_speed: profile.movement_sprint_speed,
                power_stamina: profile.power_stamina,
                power_strength: profile.power_strength,
                attacking_finishing: profile.attacking_finishing,
                skill_ball_control: profile.skill_ball_control,
                attacking_short_passing: profile.attacking_short_passing,
                skill_long_passing: profile.skill_long_passing,
                power_shot_power: profile.power_shot_power,
                mentality_vision: profile.mentality_vision,
                defending_marking_awareness: profile.defending_marking_awareness,
                defending_standing_tackle: profile.defending_standing_tackle,
                defending_sliding_tackle: profile.defending_sliding_tackle,
                mentality_aggression: profile.mentality_aggression
            };
            state.scoutedPlayer = mergedPlayer;
            initScoutInputsDOM(true);
            setView('scout');
        };

        // Delete a scouted profile
        window.deleteScoutedProfile = async function (profileId) {
            if (!confirm('Delete this scouted profile permanently?')) return;

            const formData = new URLSearchParams();
            formData.append('action', 'delete_scouted_profile');
            formData.append('id', profileId);

            try {
                const response = await fetch('index.php', {
                    method: 'POST',
                    body: formData
                });
                const json = await response.json();
                if (json.success) {
                    // Refresh the scouted view
                    await renderScoutedView();
                } else {
                    alert('Failed to delete: ' + (json.error || 'Unknown error'));
                }
            } catch (err) {
                alert('Error deleting profile: ' + err.message);
            }
        };

        // Enhanced PDF export – creates a visual scouting report
        window.exportScoutedPDF = function (profileId) {
            const profile = state.scoutedProfiles.find(p => p.id === profileId);
            if (!profile) return;

            // ---- Recreate the same tempPlayer and calc as before ----
            const tempPlayer = {
                age: profile.age,
                height_cm: profile.height_cm,
                weight_kg: profile.weight_kg,
                player_positions: profile.player_positions,
                movement_acceleration: profile.movement_acceleration,
                movement_sprint_speed: profile.movement_sprint_speed,
                power_stamina: profile.power_stamina,
                power_strength: profile.power_strength,
                attacking_finishing: profile.attacking_finishing,
                skill_ball_control: profile.skill_ball_control,
                attacking_short_passing: profile.attacking_short_passing,
                skill_long_passing: profile.skill_long_passing,
                power_shot_power: profile.power_shot_power,
                mentality_vision: profile.mentality_vision,
                defending_marking_awareness: profile.defending_marking_awareness,
                defending_standing_tackle: profile.defending_standing_tackle,
                defending_sliding_tackle: profile.defending_sliding_tackle,
                mentality_aggression: profile.mentality_aggression,
                movement_balance: 70,
                attacking_crossing: 70,
                skill_dribbling: 70,
                power_long_shots: 70,
                attacking_volleys: 70,
                movement_agility: 70,
                power_jumping: 70,
                long_name: profile.long_name,
                club_name: profile.club_name,
                nationality_name: profile.nationality_name,
                preferred_foot: profile.preferred_foot
            };
            const calc = calculateLiveStats(tempPlayer);

            // Helper: circular progress indicator
            const createCircle = (value, label, color) => {
                const radius = 35;
                const circumference = 2 * Math.PI * radius;
                const offset = circumference * (1 - value / 100);
                return `
                    <div style="text-align: center; display: inline-block; margin: 0 15px;">
                        <svg width="90" height="90" viewBox="0 0 100 100">
                            <circle cx="50" cy="50" r="${radius}" fill="none" stroke="#2d2a4a" stroke-width="8"/>
                            <circle cx="50" cy="50" r="${radius}" fill="none" stroke="${color}" stroke-width="8"
                                    stroke-dasharray="${circumference}" stroke-dashoffset="${offset}"
                                    transform="rotate(-90 50 50)" stroke-linecap="round"/>
                            <text x="50" y="58" text-anchor="middle" fill="white" font-size="22" font-weight="bold">${value}</text>
                        </svg>
                        <div style="color: #a0a0b0; font-size: 12px; margin-top: 5px;">${label}</div>
                    </div>
                `;
            };

            const attrBar = (label, value, color) => `
                <div style="margin-bottom: 15px;">
                    <div style="display: flex; justify-content: space-between; color: #ccc; font-size: 12px; margin-bottom: 4px;">
                        <span>${label}</span>
                        <span>${value}</span>
                    </div>
                    <div style="background: #2a2745; border-radius: 20px; overflow: hidden;">
                        <div style="width: ${value}%; height: 8px; background: ${color}; border-radius: 20px;"></div>
                    </div>
                </div>
            `;

            const starRating = (rating) => {
                const fullStars = Math.floor(rating);
                let stars = '';
                for (let i = 0; i < fullStars; i++) stars += '★';
                for (let i = stars.length; i < 5; i++) stars += '☆';
                return `<span style="color: #fbbf24; font-size: 18px; letter-spacing: 3px;">${stars}</span>`;
            };

            // ---- Build the HTML report as a string ----
            const reportHtml = `
                <!DOCTYPE html>
                <html>
                <head>
                    <meta charset="UTF-8">
                    <title>Scout Report - ${escapeHtml(profile.long_name)}</title>
                    <style>
                        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap');
                        body {
                            margin: 0;
                            padding: 30px;
                            background: #0a0818;
                            font-family: 'Inter', sans-serif;
                            color: #e2e2f0;
                        }
                        .report-container {
                            max-width: 1100px;
                            margin: 0 auto;
                            background: rgba(18, 14, 42, 0.95);
                            border-radius: 32px;
                            padding: 30px;
                            box-shadow: 0 20px 40px rgba(0,0,0,0.4);
                        }
                        .header { display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid rgba(245,158,11,0.3); padding-bottom: 20px; margin-bottom: 25px; }
                        .logo h1 { margin: 0; font-size: 28px; background: linear-gradient(135deg,#f59e0b,#fcd34d); -webkit-background-clip: text; background-clip: text; color: transparent; }
                        .logo p { margin: 5px 0 0; font-size: 10px; color: #f59e0b; letter-spacing: 2px; }
                        .player-badge { background: #f59e0b20; padding: 8px 18px; border-radius: 40px; font-size: 14px; border: 1px solid #f59e0b40; }
                        .player-name { font-size: 32px; font-weight: 800; margin: 0 0 5px; }
                        .player-meta { color: #aaa; font-size: 14px; margin-bottom: 20px; }
                        .overall-card { background: linear-gradient(145deg,#1e1a3a,#16122e); border-radius: 28px; padding: 20px; text-align: center; border: 1px solid #f59e0b30; margin-bottom: 30px; }
                        .overall-number { font-size: 64px; font-weight: 800; color: #f59e0b; line-height: 1; }
                        .two-columns { display: flex; gap: 30px; flex-wrap: wrap; }
                        .column { flex: 1; background: rgba(0,0,0,0.2); border-radius: 24px; padding: 20px; }
                        .section-title { font-size: 18px; font-weight: 700; border-left: 4px solid #f59e0b; padding-left: 12px; margin-bottom: 20px; }
                        .value-highlight { font-size: 22px; font-weight: 700; color: #f59e0b; }
                        footer { margin-top: 30px; text-align: center; font-size: 11px; color: #666; border-top: 1px solid #2a2745; padding-top: 20px; }
                    </style>
                </head>
                <body>
                    <div style="width: 100%; max-width: 1200px;" class="report-container">
                        <div class="header">
                            <div class="logo"><h2>RISE</h2><p>DEVELOPING TOMORROW'S CHAMPIONS</p></div>
                            <div class="player-badge">🔍 SCOUT REPORT • ${new Date().toLocaleDateString()}</div>
                        </div>
                        <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap;">
                            <div>
                                <h2 class="player-name">${escapeHtml(profile.long_name)}</h2>
                                <div class="player-meta">
                                    ${escapeHtml(profile.player_positions)} • ${escapeHtml(profile.club_name || 'Free Agent')}<br>
                                    ${escapeHtml(profile.nationality_name)} • ${profile.age} years • ${profile.height_cm}cm / ${profile.weight_kg}kg • ${profile.preferred_foot} foot
                                </div>
                            </div>
                            <div style="background:#f59e0b20; padding:8px 16px; border-radius:30px;">${starRating(profile.international_reputation || 3)}</div>
                        </div>
                        <div class="overall-card">
                            <div style="display: flex; justify-content: center; align-items: center; gap: 40px; flex-wrap: wrap;">
                                <div><div class="overall-number">${calc.overall}</div><div style="font-size:14px;">OVERALL RATING</div></div>
                                <div><div class="overall-number" style="color:#10b981;">${calc.potential}</div><div style="font-size:14px;">PEAK POTENTIAL</div></div>
                                <div><div class="value-highlight">€${(profile.calculated_value / 1000000).toFixed(2)}M</div><div style="font-size:12px;">ESTIMATED VALUE</div></div>
                            </div>
                        </div>
                        <div class="two-columns">
                            <div class="column">
                                <div class="section-title">⚡ PHYSICAL & TECH ATTRIBUTES</div>
                                ${attrBar('PACE', calc.pace, '#f59e0b')}
                                ${attrBar('SHOOTING', calc.shooting, '#f97316')}
                                ${attrBar('PASSING', calc.passing, '#8b5cf6')}
                                ${attrBar('DRIBBLING', calc.dribbling, '#ec4899')}
                                ${attrBar('DEFENDING', calc.defending, '#06b6d4')}
                                ${attrBar('PHYSICAL', calc.physic, '#10b981')}
                            </div>
                            <div class="column">
                                <div class="section-title">🏆 KEY STRENGTHS</div>
                                <div style="display: flex; flex-wrap: wrap; gap: 15px; justify-content: center; margin-bottom: 25px;">
                                    ${createCircle(calc.pace, 'PACE', '#f59e0b')}
                                    ${createCircle(calc.shooting, 'SHOOTING', '#f97316')}
                                    ${createCircle(calc.passing, 'PASSING', '#8b5cf6')}
                                </div>
                                <div style="background:#13102a; border-radius:20px; padding:15px;">
                                    <div style="display:flex; justify-content:space-between; margin-bottom:8px;">
                                        <span>💪 STAMINA</span>
                                        <span class="value-highlight">${profile.power_stamina}</span>
                                    </div>
                                    <div style="background:#2a2745; border-radius:20px; overflow:hidden; margin-bottom:15px;">
                                        <div style="width:${profile.power_stamina}%; height:6px; background:#f59e0b;"></div>
                                    </div>
                                    <div style="display:flex; justify-content:space-between;">
                                        <span>🛡️ STRENGTH</span>
                                        <span class="value-highlight">${profile.power_strength}</span>
                                    </div>
                                    <div style="background:#2a2745; border-radius:20px; overflow:hidden;">
                                        <div style="width:${profile.power_strength}%; height:6px; background:#f59e0b;"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <footer>
                            RISE Scouting System — AI‑powered analysis based on FIFA 23 regression model.<br>
                            Report generated for ${escapeHtml(profile.long_name)} on ${new Date().toLocaleString()}
                        </footer>
                    </div>
                </body>
                </html>
            `;

            // ---- Convert to PDF and download ----
            const element = document.createElement('div');
            element.innerHTML = reportHtml;
            document.body.appendChild(element);

            const opt = {
                margin:        [0.5, 0.5, 0.5, 0.5],
                filename:     `${profile.long_name.replace(/\s+/g, '_')}_Scout_Report.pdf`,
                image:        { type: 'jpeg', quality: 0.98 },
                html2canvas:  { scale: 2, letterRendering: true, useCORS: true, logging: false },
                jsPDF:        { unit: 'in', format: 'a4', orientation: 'portrait' }
            };

            html2pdf().set(opt).from(element).save().then(() => {
                document.body.removeChild(element);
            }).catch(err => {
                console.error('PDF generation failed', err);
                document.body.removeChild(element);
                alert('PDF generation failed. Please try again.');
            });
        };

        // Global Render Director Router
        function render() {
            // Update direction and language fonts classes
            document.getElementById('body-root').dir = state.isLtr ? 'ltr' : 'rtl';
            document.getElementById('body-root').style.fontFamily = state.isLtr ? "'Plus Jakarta Sans', sans-serif" : "'Cairo', sans-serif";

            // Render view specifically
            if (state.activeView === 'welcome') {
                renderLibrary();
            } else if (state.activeView === 'scout') {
                // Already handled by setView -> updateCalculatedDashboard()
            } else if (state.activeView === 'compare') {
                renderCompare();
            } else if (state.activeView === 'scouted') {
                renderScoutedView();
            }

            // Update texts in static layout
            updateStaticTextLabels();
        }

        // Localization mapping text helpers
        function updateStaticTextLabels() {
            document.getElementById('nav-library-btn').textContent = msg("Player Library");
            document.getElementById('nav-analyzer-btn').textContent = msg("Scouting Analyzer");
            document.getElementById('nav-compare-btn').textContent = msg("Compare Center");
            document.getElementById('nav-scouted-btn').textContent = msg("Scouted Profiles");

            // Scouted View static titles
            const scoutedTitle = document.getElementById('scouted-main-title');
            if (scoutedTitle) {
                scoutedTitle.textContent = msg("Scouted Candidates List");
                document.getElementById('scouted-sub-title').textContent = msg("Review, manage, tune, and export saved profile reports synced to the local database.");
            }
            document.getElementById('lang-toggle-btn').textContent = state.isLtr ? 'العربية' : 'English';
            document.getElementById('cta-btn-text').textContent = msg("Scout Candidate");

            document.getElementById('logo-sub-text').textContent = msg("PLAYERS ANALYSIS SYSTEM");

            // Welcome texts
            const welcomeTitle = document.getElementById('hero-title');
            if (welcomeTitle) {
                welcomeTitle.textContent = msg("RISE Professional Scout Hub");
                document.getElementById('hero-tag').textContent = msg("PLAYERS ANALYSIS SYSTEM");
                document.getElementById('hero-desc').textContent = msg("hero_desc");
                document.getElementById('library-search-input').placeholder = msg("Search by name, club, or nationality...");
                document.getElementById('filter-label').textContent = msg("Position:");
            }

            // Scout View texts
            const scoutTitle = document.getElementById('scout-main-title');
            if (scoutTitle) {
                scoutTitle.textContent = msg("Interactive Attribute Tuner & Prediction Model");
                document.getElementById('scout-sub-title').textContent = msg("scout_sub_title");
                document.getElementById('scout-cancel-btn').textContent = msg("Cancel & Back");
                document.getElementById('scout-save-btn').textContent = msg("Save Profile Report");

                // Form section headers
                const bioTitle = document.getElementById('bio-form-title');
                if (bioTitle) {
                    bioTitle.textContent = msg("1. Player bio-information from FIFA 23 columns");
                    document.getElementById('attr-panel-title').textContent = msg("2. Detail Technical, Physical & Mental sliders");
                    document.getElementById('scout-summary-engine-title').textContent = msg("RISE MODEL LIVE PREDICTION ENGINE");
                    document.getElementById('lbl-curr-ovr').textContent = msg("Current Rating");
                    document.getElementById('lbl-derived-ovr').textContent = msg("Derived OVR");
                    document.getElementById('lbl-peak-pot').textContent = msg("Peak Potential");
                    document.getElementById('lbl-future-ceiling').textContent = msg("Future Ceiling");
                    document.getElementById('lbl-rec').textContent = msg("Scout Recommendation:");
                    document.getElementById('lbl-radar-title').textContent = msg("3. Physical & Technical Hexagon");
                    document.getElementById('lbl-contract-title').textContent = msg("4. Predicted Contractual & Market Matrix");
                    document.getElementById('lbl-mval').textContent = msg("Market Value");
                    document.getElementById('lbl-wage').textContent = msg("Weekly Wage");
                    document.getElementById('lbl-release').textContent = msg("Release Clause");
                    document.getElementById('lbl-trend-title').textContent = msg("5. Expected Career Rating Trend Line");
                    document.getElementById('lbl-advice-title').textContent = msg("6. Tactical Blueprint & Custom Focus Areas");
                }
            }

            // Compare View texts
            const compareTitle = document.getElementById('compare-main-title');
            if (compareTitle) {
                compareTitle.textContent = msg("Side-by-Side Dual Player Comparison");
                document.getElementById('compare-sub-title').textContent = msg("compare_sub_title");
                document.getElementById('compare-back-btn').textContent = msg("Back to Database");

                const selectA = document.getElementById('lbl-select-a');
                if (selectA) {
                    selectA.textContent = msg("Select Player A (Left Target)");
                    document.getElementById('lbl-select-b').textContent = msg("Select Player B (Right Target)");
                    document.getElementById('lbl-faceoff-title').textContent = msg("Detailed Attribute Face-off Matrix");
                    document.getElementById('lbl-faceoff-sub').textContent = msg("Superstar vs Superstar");
                }
            }

            // Toast Texts
            document.getElementById('toast-title').textContent = msg("Simulation report synchronized");
            document.getElementById('toast-sub').textContent = msg("Local database stats updated.");

            // Footer Texts
            document.getElementById('footer-text').textContent = msg("footer_text");
        }

        // Setup position filter list
        function initPositionFilters() {
            const container = document.getElementById('position-filter-container');
            const posList = ['All', 'ST', 'CAM', 'CM', 'CDM', 'CB', 'RW'];
            container.innerHTML = '';
            posList.forEach(pos => {
                const isActive = state.selectedPositionFilter === pos;
                const btn = document.createElement('button');
                btn.className = `text-xs px-3 py-1.5 rounded-lg border font-bold transition-all cursor-pointer ${isActive ? 'bg-amber-400 border-amber-400 text-slate-950' : 'bg-purple-950/20 border-purple-900/40 text-slate-300 hover:bg-purple-950/40'}`;
                btn.textContent = pos;
                btn.onclick = () => {
                    state.selectedPositionFilter = pos;
                    state.currentPage = 1; // reset page when position filters change
                    initPositionFilters();
                    renderLibrary();
                };
                container.appendChild(btn);
            });
        }

        // Initialize listeners
        document.getElementById('logo-btn').onclick = () => setView('welcome');
        document.getElementById('nav-library-btn').onclick = () => setView('welcome');
        document.getElementById('nav-analyzer-btn').onclick = () => {
            // initScoutInputsDOM will skip rebuild if same player is already loaded
            initScoutInputsDOM();
            setView('scout');
        };
        document.getElementById('nav-compare-btn').onclick = () => setView('compare');
        document.getElementById('nav-scouted-btn').onclick = () => setView('scouted');

        document.getElementById('lang-toggle-btn').onclick = () => {
            state.isLtr = !state.isLtr;
            // Update slider titles and select values without fully rebuilding elements
            const p = state.scoutedPlayer;
            const selectFoot = document.querySelector('select[data-key="preferred_foot"]');
            if (selectFoot) {
                selectFoot.options[0].text = msg("Right");
                selectFoot.options[1].text = msg("Left");
            }
            render();
            // Re-render position filters
            initPositionFilters();
        };

        document.getElementById('cta-scout-btn').onclick = () => {
            // Load fresh custom player — force rebuild since the player is changing
            state.scoutedPlayer = getCustomPlayer();
            initScoutInputsDOM(true);
            setView('scout');
        };

        document.getElementById('library-search-input').oninput = (e) => {
            state.searchQuery = e.target.value;
            state.currentPage = 1; // reset page when search changes
            renderLibrary();
        };

        // Scout cancel and save actions
        document.getElementById('scout-cancel-btn').onclick = () => setView('welcome');
        document.getElementById('scout-save-btn').onclick = async () => {
            const p = state.scoutedPlayer;
            const calc = calculateLiveStats(p);

            // Build form data for the POST request
            const body = new URLSearchParams({
                action: 'save_profile',
                player_id: p.player_id,
                long_name: p.long_name,
                short_name: p.short_name || p.long_name,
                nationality_name: p.nationality_name,
                club_name: p.club_name,
                player_positions: p.player_positions,
                preferred_foot: p.preferred_foot,
                age: p.age,
                height_cm: p.height_cm,
                weight_kg: p.weight_kg,
                international_reputation: p.international_reputation,
                movement_acceleration: p.movement_acceleration,
                movement_sprint_speed: p.movement_sprint_speed,
                power_stamina: p.power_stamina,
                power_strength: p.power_strength,
                attacking_finishing: p.attacking_finishing,
                skill_ball_control: p.skill_ball_control,
                attacking_short_passing: p.attacking_short_passing,
                skill_long_passing: p.skill_long_passing,
                power_shot_power: p.power_shot_power,
                mentality_vision: p.mentality_vision,
                defending_marking_awareness: p.defending_marking_awareness,
                defending_standing_tackle: p.defending_standing_tackle,
                defending_sliding_tackle: p.defending_sliding_tackle,
                mentality_aggression: p.mentality_aggression,
                calculated_overall: calc.overall,
                calculated_potential: calc.potential,
                calculated_value: calc.value,
            });

            const toast = document.getElementById('save-toast');
            const toastTitle = document.getElementById('toast-title');
            const toastSub = document.getElementById('toast-sub');
            const toastIcon = document.getElementById('toast-icon');
            const toastEl = toast;

            try {
                const res = await fetch('index.php', { method: 'POST', body });
                const json = await res.json();

                if (json.success) {
                    // Also persist custom player edits locally
                    if (p.player_id === 999999) {
                        localStorage.setItem('scouted_custom_player', JSON.stringify(p));
                    }
                    // Green success toast
                    toastEl.style.borderLeftColor = '#22c55e';
                    toastIcon.setAttribute('data-lucide', 'check-circle-2');
                    toastIcon.className = 'w-5 h-5 text-green-500';
                    toastTitle.textContent = msg('Simulation report synchronized');
                    toastSub.textContent = `Profile #${json.id} saved to database.`;

                    await renderScoutedView();
                } else {
                    throw new Error(json.error || 'Unknown server error');
                }
            } catch (err) {
                // Red error toast
                toastEl.style.borderLeftColor = '#ef4444';
                toastIcon.setAttribute('data-lucide', 'x-circle');
                toastIcon.className = 'w-5 h-5 text-red-500';
                toastTitle.textContent = 'Save failed';
                toastSub.textContent = err.message.substring(0, 80);
            }

            // Re-render icon (Lucide replaces icon by data attribute)
            if (window.lucide) lucide.createIcons();

            toastEl.classList.remove('hidden');
            setTimeout(() => toastEl.classList.add('hidden'), 4000);
        };

        // Compare selectors change handlers
        document.getElementById('compare-select-a').onchange = (e) => {
            state.comparePlayerIdA = Number(e.target.value);
            renderCompare();
        };
        document.getElementById('compare-select-b').onchange = (e) => {
            state.comparePlayerIdB = Number(e.target.value);
            renderCompare();
        };
        document.getElementById('compare-back-btn').onclick = () => setView('welcome');

        // Startup routine
        setView('welcome');
        initPositionFilters();
        render();
    </script>
</body>

</html>
