<?php
// Dummy data (normally ye DB se aayega)
$students = [
    ["id" => 1, "name" => "Ali Khan", "roll_no" => "101"],
    ["id" => 2, "name" => "Ahmed Raza", "roll_no" => "102"],
    ["id" => 3, "name" => "Sara Ahmed", "roll_no" => "103"],
    ["id" => 4, "name" => "Hina Fatima", "roll_no" => "104"],
];

// Subjects list (normally subjects table se fetch honge)
$subjects = ["English", "Mathematics", "Science", "Urdu"];
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Dummy Marks Entry</title>
  <style>
    body { font-family: Arial, sans-serif; margin: 20px; }
    select, input[type=number] { padding: 5px; }
    table { width: 100%; border-collapse: collapse; margin-top: 20px; }
    th, td { border: 1px solid #ddd; padding: 8px; text-align: center; }
    th { background: #f4f4f4; }
    .btn { padding: 8px 15px; margin-top: 15px; background: green; color: white; border: none; cursor: pointer; }
    .btn:hover { background: darkgreen; }
  </style>
</head>
<body>

  <h2>Exam Marks Entry (Dummy Version)</h2>

  <form method="post">
    <label for="exam">Select Exam:</label>
    <select name="exam" id="exam" required>
      <option value="">-- Select Exam --</option>
      <option value="Mid Term">Mid Term</option>
      <option value="Final Term">Final Term</option>
    </select>

    <label for="class">Select Class:</label>
    <select name="class" id="class" required>
      <option value="">-- Select Class --</option>
      <option value="Class 6">Class 6</option>
      <option value="Class 7">Class 7</option>
      <option value="Class 8">Class 8</option>
    </select>

    <table>
      <thead>
        <tr>
          <th>Roll No</th>
          <th>Student Name</th>
          <?php foreach ($subjects as $sub): ?>
            <th><?= $sub ?></th>
          <?php endforeach; ?>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($students as $stu): ?>
          <tr>
            <td><?= $stu['roll_no'] ?></td>
            <td><?= $stu['name'] ?></td>
            <?php foreach ($subjects as $sub): ?>
              <td><input type="number" name="marks[<?= $stu['id'] ?>][<?= $sub ?>]" min="0" max="100" placeholder="0-100"></td>
            <?php endforeach; ?>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>

    <button type="submit" class="btn">Save Marks</button>
  </form>

  <?php
  if ($_SERVER["REQUEST_METHOD"] == "POST") {
      echo "<h3>Submitted Data (Dummy Display)</h3>";
      echo "<pre>";
      print_r($_POST);
      echo "</pre>";
  }
  ?>

</body>
</html>
