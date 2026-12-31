<?php
require 'connect.php';



$sql = "SELECT * FROM exam_player ORDER BY player_id";
$stmt = $pdo->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Players</title>
	  <link rel="stylesheet" href="styles.css">
</head>
<body>
	<h1>Players</h1>
	<form method="POST">
		player_name:
		<input type="text" name="playername"><br>
		age:
		<input type="number" name="age"><br>
		city_id:
		<input type="number" name="cityid"><br>

		<button type="submit" value="submit">Submit</button>

	</form>

	<table>
		<tr>
			<th>player_name</th>
			<th>age</th>
			<th>city_name</th>

			<?php while($row =$stmt->fetch($PDO::FETCH_ASSOC)){
				?>
				<th><?php echo htmlspecialchars($row["player_name"]); ?></th>
				<th><?php echo htmlspecialchars($row["age"]); ?></th>
				<th><?php echo htmlspecialchars($row["city_name"]); ?></th>
			<?php }
			?>
		</tr>
	</table>

</body>
</html>