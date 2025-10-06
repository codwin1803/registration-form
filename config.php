<?php
$host_name = 'localhost';
$db_name  = 'registration_form';
$username = 'root';
$password = "";


$dsn = "mysql:host=$host_name;dbname=$db_name;charset=UTF8";

try {
	$pdo = new PDO($dsn, $username, $password);

	if ($pdo) {
		echo "Connected to the $db_name database successfully!";
	}
} catch (PDOException $e) {
	echo $e->getMessage();
}


// SQL statement for creating new tables
// $statements =
// 	'CREATE TABLE authors( 
//         author_id   INT AUTO_INCREMENT,
//         first_name  VARCHAR(100) NOT NULL, 
//         middle_name VARCHAR(50) NULL, 
//         last_name   VARCHAR(100) NULL,
//         PRIMARY KEY(author_id)
//     )';

//     $pdo->exec($statements);

//     $name = 'micheal';
//     $sql = 'INSERT INTO authors(first_name) VALUES(:first_name)';

//     $statement = $pdo->prepare($sql);
//     $statement->execute([
// 	':first_name' => $name
// ]);

// $publisher_id = $pdo->lastInsertId();
echo "<br>";

// // SQL to retrieve data
// $sql = "SELECT * FROM users"; 
// $stmt = $pdo->query($sql);

// // Fetch the data
// while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
//     echo "ID: " . $row['author_id'] . " - Name: " . $row['first_name'] . "<br>";
// }



// try {
//     $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

//     // SQL SELECT query
//     $sql = "SELECT * FROM users"; 

//     // Execute the query
//     $stmt = $pdo->query($sql);

//     // Fetch all rows
//     $users = $stmt->fetchAll(PDO::FETCH_ASSOC);

//     // Display results
//     foreach ($users as $user) {
//         echo "ID: " . $user['id'] . "<br>";
//         echo "Name: " . $user['name'] . "<br>";
//         echo "Email: " . $user['email'] . "<br><hr>";
//     }

// } catch (PDOException $e) {
//     echo "Connection failed: " . $e->getMessage();
// }


// fetch specific columns

$sql = "SELECT name, email FROM users";
$stmt = $pdo->query($sql);
$users = $stmt->fetchAll(PDO::FETCH_ASSOC);

foreach ($users as $user) {
    echo "Name: " . $user['name'] . "<br>";
    echo "Email: " . $user['email'] . "<br><hr>";
}


// //get user by  email

// $email = 'johndoe@example.com';  // You can also get this from a form ($_POST or $_GET)

// $sql = "SELECT id, name, email FROM users WHERE email = :email";
// $stmt = $pdo->prepare($sql);
// $stmt->bindParam(':email', $email);
// $stmt->execute();

// $user = $stmt->fetch(PDO::FETCH_ASSOC);

// if ($user) {
//     echo "User ID: " . $user['id'] . "<br>";
//     echo "Name: " . $user['name'] . "<br>";
//     echo "Email: " . $user['email'] . "<br>";
// } else {
//     echo "User not found.";
// }



// // get users that name starts with a particular alphabet(s)

// $search = 'Jo%';

// $sql = "SELECT name, email FROM users WHERE name LIKE :search";
// $stmt = $pdo->prepare($sql);
// $stmt->bindParam(':search', $search);
// $stmt->execute();

// $users = $stmt->fetchAll(PDO::FETCH_ASSOC);

// foreach ($users as $user) {
//     echo "Name: " . $user['name'] . "<br>";
//     echo "Email: " . $user['email'] . "<br><hr>";
// }





// // Update data
// $sql = "UPDATE users SET name = :name WHERE email = :email";
// $stmt = $pdo->prepare($sql);  // Prepare the query

// // Bind parameters
// $stmt->bindParam(':name', $name);
// $stmt->bindParam(':email', $email);

// // Assign values to the parameters
// $name = 'james';
// $email = 'johnbron762@gmail.com';

// // Execute the query
// $stmt->execute();

// echo "Record updated successfully!";
// echo "<br>";


// // Delete data
// $sql = "DELETE FROM users WHERE id = :id";
// $stmt = $pdo->prepare($sql);  // Prepare the query

// // Bind parameters
// $stmt->bindParam(':id', $id);

// // Assign value to the parameter

// $id = 25;  // For example, delete the user with ID = 1

// // Execute the query
// $stmt->execute();

// echo "Record deleted successfully!";
// ?>

