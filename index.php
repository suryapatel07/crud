<?php
$insert=false;
$servername="localhost";
$username="root";
$password="";
$database="crud";
$conn= mysqli_connect($servername,$username,$password,$database);

//die if the connection is not successful
if(!$conn){
  die("Sorry we failed to connect:".mysqli_connect_error());
}
if($_SERVER['REQUEST_METHOD']=='POST'){
  $Title=$_POST['Title'];
  $Description=$_POST['desc'];
  $sql="INSERT INTO `notes` ( `Title`, `Description`) VALUES ('$Title','$Description')";
  $result=mysqli_query($conn,$sql);
  
   if($result){
     $insert=TRUE;
  
   }
   else{
    echo "The record not added successfully because of this error" . mysqli_error($conn);
   }
}

?>

<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>iNotes</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">

    <link rel="stylesheet" href="//cdn.datatables.net/2.3.2/css/dataTables.dataTables.min.css">
      <link rel="stylesheet" href="//cdn.datatables.net/1.10.20/css/jquery.dataTables.min.css">
     <script src="//cdn.datatables.net/2.3.2/js/dataTables.min.js"></script>
    
   
  </head>
  <body>
   
<!-- Edit Modal -->
<!-- <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#editModal">
  Edit note
</button>-->

<!-- Modal -->
<div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="editModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="editModalLabel">Edit Note</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
       <input type="hidden" name="SnoEdit" id="SnoEdit">

        <form action="/crud/index.php" method="post">  
  <div class="form-group">
    <label for="title" class="form-label">Note Title</label>
    <input type="text" class="form-control" id="TitleEdit" name="TitleEdit" aria-describedby="emailHelp">
      </div>
      <div class="form-group">
    <label for="desc" class="form-label">Note Description</label>
      <textarea class="form-control" placeholder="" id="descEdit" name="descEdit"></textarea>
</div>
  <button  type="submit" class="btn btn-primary">add note</button>

</form>
</div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        <button type="button" class="btn btn-primary">Save changes</button>
      </div>
    </div>
  </div>
</div>
    
    <nav class="navbar navbar-expand-lg bg-dark navbar-dark">
  <div class="container-fluid">
    <a class="navbar-brand text-white" href="#">iNotes</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarSupportedContent">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item">
          <a class="nav-link active" aria-current="page" href="#">Home</a>
        </li>
        <li class="nav-item">
          <a class="nav-link " href="#">about us</a>
        </li>
        <li class="nav-item">
          <a class="nav-link " href="#">contact us</a>
        </li>
        
      </ul>
      <form class="d-flex" role="search">
        <input class="form-control me-2" type="search" placeholder="Search" aria-label="Search"/>
        <button class="btn btn-outline-success" type="submit">Search</button>
      </form>
    </div>
  </div>
</nav>
<?php

if ($insert) {
  echo "<div class='alert alert-success alert-dismissible fade show' role='alert'>
    <strong>Success!</strong> Your note has been inserted successfully.
    <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button>
  </div>";
}

?>

  <div class="container my-4">
    
      <h2>Add a note</h2>
    <form action="/crud/index.php" method="post">  
  <div class="mb-3 my-4">
    <label for="title" class="form-label">Note Title</label>
    <input type="text" class="form-control" id="Title" name="Title" aria-describedby="emailHelp">
    
  <div class="mb-3 my-4">
    <label for="desc" class="form-label">Note Description</label>
      <textarea class="form-control" placeholder="" id="desc" name="desc"></textarea>

  </div>

  <div class="form-floating">
  <label for="floatingTextarea"></label>
</div>
  
  <button  type="submit" class="btn btn-primary">add note</button>
</form>
  </div>
  <div class="container">
    <?php

     $sql = "SELECT * FROM `notes`";

$result = mysqli_query($conn, $sql);

// ✅ Check if query was successful
if (!$result) {
    die("Query failed: " . mysqli_error($conn));
}

// ✅ Now safely fetch rows
/*while ($row = mysqli_fetch_assoc($result)) {
    echo $row['Sno'] . ". Title: " . $row['Title'] . " | Desc is: " . $row['Description'];
    echo "<br>";
}*/
 ?>
<table class="table" id="myTable">
  <thead>
    <tr>
      <th scope="col">S.no</th>
      <th scope="col">Title</th>
      <th scope="col">Description</th>
      <th scope="col">Actions</th>
    </tr>
  </thead>
  <tbody>
     <?php

     $sql = "SELECT * FROM `notes`";

     $result = mysqli_query($conn, $sql);

// ✅ Check if query was successful
if (!$result) {
    die("Query failed: " . mysqli_error($conn));
}

// ✅ Now safely fetch rows
 $Sno=0;
while ($row = mysqli_fetch_assoc($result)) {
     $Sno= $Sno+1;
    echo "<tr>
            <th scope='row'>". $Sno . "</th>
            <td>". $row['Title'] . "</td>
            <td>". $row['Description'] . "</td>
            <td> <button class='edit btn btn-sm btn-primary' id=".$row['Sno'].">Edit</button> <button class='delete btn btn-sm btn-primary' id=d".$row['Sno'].">Delete</button>  </td>
          </tr>";
        
}

?>
    
  </tbody>
</table>
  </div>
 <hr>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>
  <!-- Optional JavaScript -->
  <!-- jQuery first, then Popper.js, then Bootstrap JS -->
  <script src="https://code.jquery.com/jquery-3.4.1.slim.min.js"
    integrity="sha384-J6qa4849blE2+poT4WnyKhv5vZF5SrPo0iEjwBvKU7imGFAV0wwj1yYfoRSJoZ+n"
    crossorigin="anonymous"></script>
  <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.0/dist/umd/popper.min.js"
    integrity="sha384-Q6E9RHvbIyZFJoft+2mJbHaEWldlvI9IOYy5n3zV9zzTtmI3UksdQRVvoxMfooAo"
    crossorigin="anonymous"></script>
  <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/js/bootstrap.min.js"
    integrity="sha384-wfSDF2E50Y2D1uUdj0O3uMBJnjuUD4Ih7YwaYd1iqfktj0Uod8GCExl3Og8ifwB6"
    crossorigin="anonymous"></script>
  <script src="//cdn.datatables.net/1.10.20/js/jquery.dataTables.min.js"></script>
  <script>
    $(document).ready(function () {
      $('#myTable').DataTable();

    });
    </script>
     <script>
    edits = document.getElementsByClassName('edit');
    Array.from(edits).forEach((element) => {
      element.addEventListener("click", (e) => {
        console.log("edit ",);
        tr = e.target.parentNode.parentNode;
        title = tr.getElementsByTagName("td")[0].innerText;
        description = tr.getElementsByTagName("td")[1].innerText;
        console.log(title, description);
        TitleEdit.value = Title;
        descEdit.value = desc;
        SnoEdit.value = e.target.id;
        console.log(e.target.id)
        $('#editModal').modal('toggle');
      })
    })
      
     </script>

  </body>
</html>