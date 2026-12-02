<?php
$result = null;
$meaning = null;
$name1 = '';
$name2 = '';

$meanings = [
    'F' => ['label' => 'Friends',    'emoji' => '🤝'],
    'L' => ['label' => 'Love',       'emoji' => '❤️'],
    'A' => ['label' => 'Attraction', 'emoji' => '😍'],
    'M' => ['label' => 'Marriage',   'emoji' => '💍'],
    'E' => ['label' => 'Enemies',    'emoji' => '😡'],
    'S' => ['label' => 'Sister',     'emoji' => '👭'],
];

function computeFlames($name1, $name2)
{
    $a = str_split(strtolower(preg_replace('/[^a-zA-Z]/', '', $name1)));
    $b = str_split(strtolower(preg_replace('/[^a-zA-Z]/', '', $name2)));

    foreach ($a as $i => $ch) {
        $idx = array_search($ch, $b);
        if ($idx !== false) {
            unset($a[$i]);
            unset($b[$idx]);
        }
    }

    $count = count($a) + count($b);
    if ($count === 0) {
        $count = 1;
    }

    $flames = ['F', 'L', 'A', 'M', 'E', 'S'];
    $start = 0;
    while (count($flames) > 1) {
        $n = count($flames);
        $removeAt = ($start + $count - 1) % $n;
        array_splice($flames, $removeAt, 1);
        $n = count($flames);
        $start = $n > 0 ? $removeAt % $n : 0;
    }

    return $flames[0];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['name1']) && isset($_POST['name2'])) {
    $name1 = trim($_POST['name1']);
    $name2 = trim($_POST['name2']);

    if ($name1 !== '' && $name2 !== '') {
        $result = computeFlames($name1, $name2);
        $meaning = $meanings[$result];

        $srini = fopen('srinivasan.txt', 'a');
        fwrite($srini, "\n");
        fwrite($srini, "name1:" . $name1);
        fwrite($srini, "\n");
        fwrite($srini, "name2:" . $name2);
        fwrite($srini, "\n");
        fwrite($srini, "result:" . $meaning['label']);
        fwrite($srini, "\n");
        fwrite($srini, "-------------------------------------");
        fwrite($srini, "\n");
        fclose($srini);
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>FLAMES Game</title>
<link rel="icon" href="data:image/svg+xml,<svg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 100 100%22><text y=%22.9em%22 font-size=%2290%22>🔥</text></svg>">
<style>
    :root {
        --pink: #ff5da2;
        --red: #ff3b5c;
        --purple: #7b2ff7;
        --card-bg: rgba(255, 255, 255, 0.95);
    }

    * {
        box-sizing: border-box;
    }

    html, body {
        margin: 0;
        padding: 0;
        min-height: 100%;
    }

    body {
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        background: linear-gradient(135deg, var(--red), var(--pink) 50%, var(--purple));
        background-attachment: fixed;
        min-height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 24px 16px;
    }

    .card {
        width: 100%;
        max-width: 420px;
        background: var(--card-bg);
        border-radius: 20px;
        padding: 32px 28px;
        box-shadow: 0 20px 50px rgba(0, 0, 0, 0.25);
        text-align: center;
    }

    h1 {
        margin: 0 0 4px;
        font-size: 1.9rem;
        color: #333;
    }

    h1 .flame {
        -webkit-text-fill-color: initial;
    }

    .subtitle {
        margin: 0 0 24px;
        color: #777;
        font-size: 0.95rem;
    }

    form {
        display: flex;
        flex-direction: column;
        gap: 16px;
    }

    .field {
        text-align: left;
    }

    label {
        display: block;
        font-size: 0.8rem;
        font-weight: 600;
        color: #555;
        margin-bottom: 6px;
        letter-spacing: 0.03em;
        text-transform: uppercase;
    }

    input[type="text"] {
        width: 100%;
        padding: 12px 14px;
        font-size: 1rem;
        border: 2px solid #eee;
        border-radius: 10px;
        outline: none;
        transition: border-color 0.2s, box-shadow 0.2s;
    }

    input[type="text"]:focus {
        border-color: var(--pink);
        box-shadow: 0 0 0 3px rgba(255, 93, 162, 0.2);
    }

    button {
        margin-top: 8px;
        padding: 14px;
        font-size: 1.05rem;
        font-weight: 700;
        color: #fff;
        background: linear-gradient(135deg, var(--red), var(--purple));
        border: none;
        border-radius: 10px;
        cursor: pointer;
        letter-spacing: 0.03em;
        transition: transform 0.15s, box-shadow 0.15s;
    }

    button:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(123, 47, 247, 0.35);
    }

    button:active {
        transform: translateY(0);
    }

    .result {
        margin-top: 28px;
        padding: 20px;
        border-radius: 14px;
        background: linear-gradient(135deg, #fff0f5, #ffe6ee);
        border: 2px dashed var(--pink);
        animation: pop 0.4s ease;
    }

    .result .emoji {
        font-size: 2.6rem;
        display: block;
        margin-bottom: 6px;
    }

    .result .names {
        font-size: 0.95rem;
        color: #666;
        margin-bottom: 6px;
    }

    .result .label {
        font-size: 1.5rem;
        font-weight: 800;
        color: var(--purple);
    }

    @keyframes pop {
        from { transform: scale(0.85); opacity: 0; }
        to { transform: scale(1); opacity: 1; }
    }

    @media (max-width: 480px) {
        .card {
            padding: 26px 20px;
            border-radius: 16px;
        }

        h1 {
            font-size: 1.6rem;
        }

        .result .label {
            font-size: 1.25rem;
        }
    }
</style>
</head>
<body>
<audio id="srini-audio">
    <source src="audio.mp3" type="audio/mpeg">
</audio>

<div class="card">
    <h1>🔥 FLAMES Game</h1>
    <p class="subtitle">Enter two names and find out your fate!</p>

    <form action="index.php" method="post">
        <div class="field">
            <label for="name1">Your Name</label>
            <input type="text" name="name1" id="name1" placeholder="e.g. ajith" value="<?php echo htmlspecialchars($name1); ?>" required>
        </div>
        <div class="field">
            <label for="name2">Their Name</label>
            <input type="text" name="name2" id="name2" placeholder="e.g. shalini" value="<?php echo htmlspecialchars($name2); ?>" required>
        </div>
        <button type="submit" name="flames" id="click">Reveal Result ✨</button>
    </form>

    <?php if ($result): ?>
    <div class="result">
        <span class="emoji"><?php echo $meaning['emoji']; ?></span>
        <div class="names"><?php echo htmlspecialchars($name1); ?> &amp; <?php echo htmlspecialchars($name2); ?></div>
        <div class="label"><?php echo $meaning['label']; ?></div>
    </div>
    <?php endif; ?>
</div>

<?php if ($result): ?>
<script>
    window.addEventListener('load', function () {
        var audio = document.getElementById('srini-audio');
        audio.play().catch(function () {});
    });
</script>
<?php endif; ?>
</body>
</html>
