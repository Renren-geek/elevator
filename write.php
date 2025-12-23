<?php
ini_set('display_errors', 0); 

$name = isset($_POST["name"]) ? htmlspecialchars($_POST["name"]) : "匿名";
$my_y = (int)$_POST["my_y"];
$all_y = explode(',', $_POST["all_y"]); 
$max_y = (int)$_POST["max_y"];
$action = $_POST["action"];
$time = date("Y-m-d H:i:s");

sort($all_y);
$my_pos = array_search($my_y, $all_y) + 1; 

$is_ok = false; $msg = "";

// 判定ロジック
if ($action === "hold") {
    if ($my_pos <= 2) { $is_ok = true; $msg = "担当としての職務を完遂しました。"; }
    else { $is_ok = true; $msg = "担当が他にいるのに開閉を担当。優しさが担当をクビに追い込みました。"; }
} elseif ($action === "rank_mid") {
    if ($my_pos <= 2) { $is_ok = false; $msg = "担当が2-4番目に降車。職務放棄につきクビ。"; }
    elseif ($my_y == $max_y) { $is_ok = true; $msg = "GCEOが順番を譲りました。しかしドアを持たせた担当は即日解雇。"; }
    else { $is_ok = true; $msg = "適切な順序で降車しました。"; }
} elseif ($action === "leave_1") {
    if ($my_y == $max_y) { $is_ok = true; $msg = "GCEOとして、真っ先に降車。当然の権利。"; }
    else { $is_ok = false; $msg = "上司（{$max_y}年目）を差し置いて降車。不敬罪でクビ。"; }
}

$result = $is_ok ? "生存" : "クビ";

$log_dir = "data";
$log_file = $log_dir . "/log.txt";
$log_data = $time . "," . $name . "," . $result . "," . $msg . "\n";

if (!file_exists($log_dir)) {
    mkdir($log_dir, 0777, true);
}

$write_result = @file_put_contents($log_file, $log_data, FILE_APPEND | LOCK_EX);

if ($write_result === false) {
}
?>
<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>判定完了</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-black text-white min-h-screen flex items-center justify-center p-6 text-center">
    <div class="max-w-sm w-full p-10 bg-slate-900 border-t-8 <?= $is_ok ? 'border-cyan-500' : 'border-red-600' ?> shadow-2xl">
        <h1 class="text-6xl font-black mb-6 italic <?= $is_ok ? 'text-cyan-400' : 'text-red-600' ?>"><?= $result ?></h1>
        <p class="mb-10 text-slate-300 font-bold leading-relaxed text-sm"><?= $msg ?></p>
        
        <?php if ($write_result === false): ?>
            <p class="text-red-500 text-[10px] mb-4">※システム警告：戦歴の保存に失敗しました。フォルダの権限を確認してください。</p>
        <?php endif; ?>

        <div class="grid grid-cols-2 gap-4 text-xs font-bold">
            <a href="post.php" class="py-4 bg-slate-800 hover:bg-slate-700 skew-x-[-10deg]">リトライ</a>
            <a href="read.php" class="py-4 bg-cyan-600 hover:bg-cyan-500 skew-x-[-10deg]">戦歴を確認</a>
        </div>
    </div>
</body>
</html>