<section class="reviews">

<h1>Student Reviews</h1>

<table border="1" width="100%" cellspacing="0" cellpadding="10">

<tr>
<th>Student Name</th>
<th>Training</th>
<th>Trainer</th>
<th>Training Rating</th>
<th>Trainer Knowledge</th>
<th>Material Quality</th>
<th>Suggestions</th>
</tr>

<?php

include "db.php";

$sql = "SELECT * FROM feedback ORDER BY id DESC";
$result = $conn->query($sql);

if($result->num_rows > 0){

while($row = $result->fetch_assoc()){
?>

<tr>

<td><?php echo $row['student_name']; ?></td>
<td><?php echo $row['training_program']; ?></td>
<td><?php echo $row['trainer_name']; ?></td>
<td><?php echo $row['training_rating']; ?></td>
<td><?php echo $row['trainer_knowledge']; ?></td>
<td><?php echo $row['material_quality']; ?></td>
<td><?php echo $row['suggestions']; ?></td>

</tr>

<?php
}

}else{
echo "<tr><td colspan='7'>No Reviews Yet</td></tr>";
}

$conn->close();
?>

</table>

</section>