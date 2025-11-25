<?php 
include 'config.php';
include 'header.php';
include 'sidebar.php';
?>

<div class="content-wrapper">
  <div class="content-header">
    <div class="container-fluid">
      <h1 class="m-0">Profil Pengguna</h1>

      <ol class="breadcrumb float-sm-right">
        <li class="breadcrumb-item"><a href="index.php">Home</a></li>
        <li class="breadcrumb-item active">Profil</li>
      </ol>
    </div>
  </div>

  <section class="content">
    <div class="container-fluid">

      <div class="card card-primary card-outline">
        <div class="card-body box-profile">

          <div class="text-center">
            <img class="profile-user-img img-fluid img-circle"
                 src="dist/img/user2-160x160.jpg"
                 alt="User profile picture">
          </div>

          <h3 class="profile-username text-center">Alexander Pierce</h3>
          <p class="text-muted text-center">Administrator</p>

          <ul class="list-group list-group-unbordered mb-3">
            <li class="list-group-item">
              <b>Email</b> <span class="float-right">alexander@example.com</span>
            </li>
            <li class="list-group-item">
              <b>No HP</b> <span class="float-right">0812-3456-7890</span>
            </li>
            <li class="list-group-item">
              <b>Username</b> <span class="float-right">alexpierce</span>
            </li>
          </ul>

          <a href="#" class="btn btn-primary btn-block"><b>Edit Profil</b></a>
        </div>
      </div>

    </div>
  </section>
</div>

<?php 
include 'footer.php';
include 'scripts.php';
?>
