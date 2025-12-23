<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8"><title>戦績一覧</title><script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-black text-slate-300 p-6 font-sans text-xs">
    <div class="max-w-4xl mx-auto">
        <h1 class="text-xl font-black mb-8 italic text-cyan-500 border-l-4 border-cyan-500 pl-4 tracking-widest uppercase">エレベーターでの戦歴</h1>
        <div class="bg-slate-900 border border-slate-800 shadow-2xl overflow-hidden">
            <table class="w-full text-left">
                <thead class="bg-slate-800 text-slate-500 uppercase">
                    <tr>
                        <th class="p-4 border-b border-slate-700">日時</th>
                        <th class="p-4 border-b border-slate-700">名前</th>
                        <th class="p-4 border-b border-slate-700">結果</th>
                        <th class="p-4 border-b border-slate-700">備考（詳細）</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800">
                    <?php
                    $logfile = "data/log.txt";
                    if (file_exists($logfile)) {
                        $lines = array_reverse(file($logfile)); 
                        foreach ($lines as $line) {
                            $d = explode(",", htmlspecialchars(trim($line)));
                            if(count($d) < 4) continue;
                            $color = ($d[2] === "生存") ? "text-cyan-400" : "text-red-500";
                            echo "<tr class='hover:bg-slate-800/50 transition-colors'>";
                            echo "<td class='p-4 font-mono text-slate-500 text-[10px]'>$d[0]</td>";
                            echo "<td class='p-4 font-bold text-slate-200'>$d[1]</td>";
                            echo "<td class='p-4 font-black $color'>$d[2]</td>";
                            echo "<td class='p-4 text-slate-400'>$d[3]</td>";
                            echo "</tr>";
                        }
                    } else {
                        echo "<tr><td colspan='4' class='p-10 text-center text-slate-600'>NO DATA FOUND</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
        <div class="mt-8 text-center"><a href="post.php" class="text-slate-600 hover:text-cyan-400 underline underline-offset-8 italic">エレベーターに戻る</a></div>
    </div>
</body>
</html>