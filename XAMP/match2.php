

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gaming Leaderboard</title>
</head>
<body>
    <h2>Upload de Gamer Scores</h2>


    <form method="POST" action="">
        <table>
            <thead>
                <tr>
                    <th>Gamer Tag</th>
                    <th>Score</th>
                </tr>
            </thead>
            <tbody>
                <!-- We gaam meerdere rijen in de tabel zettem -->
                 <?php for ($i=0; $i<5; $i++):       ?>
                    <tr>
                        <td><input type="text" name="gamers[<?php echo $i; ?>][tag]" placeholder="vb. WarcraftPlayer"></td>
                   </tr>
                   <?php endfor; ?>
           </tbody>
        </table>
    </form>


</body>
</html>