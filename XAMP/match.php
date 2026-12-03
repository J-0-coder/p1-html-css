!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"></head><body>
$host = "localhost";
$user = "root";
$password = "";

try{

    echo "Deze code wordt uitgevoerd";
    $pdo = new PDO("mysql:host=$host", $user, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
 
    $pdo->exec("CREATE DATABASE IF NOT EXISTS gaming_leaderboard2");
    $pdo->exec("USE gaming_leaderboard2");

    $pdo->exec(CREATE TABLE IF NOT EXISTS gamers (
        id INT AUTO_INCREMENT PRIMARY KEY,
        gamer_tag VARCHAR(50) NOT NULL,
        score INT NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )");

    echo "<br> Database en tabel zijn aangemaakt";

}
catch(PDOException $e)
{

    echo "deze code wordt uitgevoerd als een fout is in de try block";
echo "deze code wordt uitgevoerd als een fout is in de try block";
    die("ERROR: Could not connect. " . $e->getMessage());

}
</body>
</html>