<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
  <meta name="description" content="" />
  <meta name="author" content="" />
  <title>Finder HUB</title>
  <link rel="icon" type="image/x-icon" href="assets/img/favicon.ico" />
  <!-- Font Awesome icons (free version)-->
  <script src="https://use.fontawesome.com/releases/v6.1.0/js/all.js" crossorigin="anonymous"></script>
  <!-- Google fonts-->
  <link href="https://fonts.googleapis.com/css?family=Saira+Extra+Condensed:500,700" rel="stylesheet" type="text/css" />
  <link href="https://fonts.googleapis.com/css?family=Muli:400,400i,800,800i" rel="stylesheet" type="text/css" />
  <!-- Core theme CSS (includes Bootstrap)-->
  <link href="css/styles.css" rel="stylesheet" />
  <!-- Bootstrap core JS-->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>

  <script src="https://code.jquery.com/jquery-3.2.1.slim.min.js" integrity="sha384-KJ3o2DKtIkvYIK3UENzmM7KCkRr/rE9/Qpg6aAZGJwFDMVNA/GpGFF93hXpG5KkN" crossorigin="anonymous"></script>
  <script src="https://cdn.jsdelivr.net/npm/popper.js@1.12.9/dist/umd/popper.min.js" integrity="sha384-ApNbgh9B+Y1QKtv3Rn7W3mgPxhU9K/ScQsAP7hUibX39j7fakFPskvXusvfa0b4Q" crossorigin="anonymous"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/js/bootstrap.min.js" integrity="sha384-JZR6Spejh4U02d8jOt6vLEHfe/JQGiRRSQQxSfFWpi1MquVdAyjUar5+76PVCmYl" crossorigin="anonymous"></script>

  <!-- Core theme JS-->
  <script src="js/scripts.js"></script>
  <?php if ($_SESSION["logged-in"]) {  ?>
    <div class="d-flex flex-column border-bottom">
      <div class="align-self-end" style="margin: 10px;">
        <button class="btn btn-outline-dark shadow" type="button" data-toggle="collapse" data-target="#collapseLangMenu" aria-expanded="false" aria-controls="collapseLangMenu">
          Lang
        </button>

        <div class="collapse position-absolute" id="collapseLangMenu">
          <div class="card card-body">
            <ul class="list-group">
              <li class="list-group-item">EN</li>
              <li class="list-group-item">TR</li>
            </ul>
          </div>
        </div>

        <button class="btn btn-outline-dark shadow" type="button" data-toggle="collapse" data-target="#collapseRightMenu" aria-expanded="false" aria-controls="collapseRightMenu">
          IMG <?php echo $_SESSION["user_name"] ?>
        </button>

        <div class="collapse position-absolute" id="collapseRightMenu">
          <div class="card card-body p-0">
            <ul class="list-group">
              <li class="list-group-item">Settings</li>
              <li class="list-group-item p-auto">

                <form class="" action="login.php?action=logout" method="POST">
                  <input class="btn btn-sm btn-outline-dark" type="submit" value="Logout"></input>
                </form>
              </li>
            </ul>
          </div>
        </div>
      </div>
    </div>
  <?php } ?>
</head>

</html>