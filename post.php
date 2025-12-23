<?php
function getTitle($y) {
    if ($y >= 40) return 'GCEO';
    if ($y >= 35) return '本部長';
    if ($y >= 30) return '部長';
    if ($y >= 20) return '次長';
    if ($y >= 10) return '課長';
    return '担当';
}
$my_y = rand(1, 45);
$my_t = getTitle($my_y);
$others = [];
for ($i = 0; $i < 4; $i++) {
    $y = rand(1, 45);
    $others[] = ['y' => $y, 't' => getTitle($y)];
}
$all_y = array_column($others, 'y');
$all_y[] = $my_y;
$max_y = max($all_y);
?>
<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>エレベーター・サバイバル</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>.cyber-bg { background: radial-gradient(circle at center, #0f172a 0%, #000000 100%); }</style>
</head>
<body class="cyber-bg text-slate-200 min-h-screen flex items-center justify-center p-4 overflow-hidden relative text-sm">
    <div id="popup" class="fixed inset-0 bg-black/95 z-50 flex items-center justify-center p-6 backdrop-blur-md">
        <div class="max-w-md w-full border-2 border-cyan-500 p-8 bg-slate-900 shadow-[0_0_50px_rgba(6,182,212,0.3)] text-center">
            <h2 class="text-2xl font-black text-cyan-400 mb-6 italic border-b border-cyan-900 pb-2">弊社の社内規則（エレベーター編）</h2>
            <div class="space-y-4 font-bold text-left text-sm">
                <p class="text-red-500 bg-red-500/10 p-2 border-l-4 border-red-600">【掟 1】降車は「年次順」が絶対。秩序を乱す者は即刻解雇。</p>
                <p class="text-yellow-400 bg-yellow-400/10 p-2 border-l-4 border-yellow-500">【掟 2】若手（担当）上位2名は、ドアの開閉操作を死守せよ。さもなくば居場所はない。</p>
            </div>
            <button onclick="document.getElementById('popup').remove()" class="mt-8 w-full py-4 bg-cyan-600 text-white font-black text-xl hover:bg-cyan-400 transition-all skew-x-[-10deg]">搭乗する</button>
        </div>
    </div>
    <div class="max-w-sm w-full bg-slate-900/90 border border-slate-700 p-6 rounded shadow-2xl z-10 relative">
        <div class="flex justify-between items-center mb-6 bg-slate-800/50 p-4 border-b-2 border-cyan-500 text-cyan-400">
            <div><p class="text-[10px] font-bold">役職</p><h3 class="text-base font-black italic"><?= $my_t ?></h3></div>
            <div class="text-right"><p class="text-[10px] text-slate-500 font-bold uppercase">年次</p><p class="text-base font-bold"><?= $my_y ?>年目</p></div>
        </div>
        <div class="space-y-2 mb-8">
            <?php foreach($others as $o): ?>
            <div class="flex justify-between bg-black/40 p-2.5 border border-slate-800 rounded-sm">
                <span class="text-slate-300 font-bold text-xs"><?= $o['t'] ?></span>
                <span class="text-slate-500 font-mono text-[10px]"><?= $o['y'] ?>年目</span>
            </div>
            <?php endforeach; ?>
        </div>
        <form action="write.php" method="POST" class="space-y-4">
            <input type="hidden" name="my_y" value="<?= $my_y ?>">
            <input type="hidden" name="all_y" value="<?= implode(',', $all_y) ?>">
            <input type="hidden" name="max_y" value="<?= $max_y ?>">
            <input type="text" name="name" placeholder="氏名を入力" required class="w-full p-3 bg-black border border-slate-700 text-cyan-400 font-bold outline-none text-center">
            <div class="grid grid-cols-1 gap-2 pt-2">
                <button name="action" value="hold" class="w-full py-3.5 bg-slate-800 border-b-4 border-slate-950 font-bold hover:bg-slate-700 active:border-0 active:translate-y-1">開閉ボタンを死守する</button>
                <div class="grid grid-cols-2 gap-2 text-[10px]">
                    <button name="action" value="rank_mid" class="py-3.5 bg-cyan-900/80 border-b-4 border-cyan-950 font-bold hover:bg-cyan-700 text-white">2-4番目に降りる</button>
                    <button name="action" value="leave_1" class="py-3.5 bg-red-900/80 border-b-4 border-red-950 font-bold hover:bg-red-700 text-white">真っ先に降りる</button>
                </div>
            </div>
        </form>
    </div>
</body>
</html>