<nav class="navbar navbar-expand-sm navbar-dark bg-info">
        <div class="container-fluid">
          <img src="images/my logo.png" class="rounded-circle" alt="my logo" width="70" height="70">
          <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mynavbar">
            <span class="navbar-toggler-icon"></span>
          </button>
          <div class="collapse navbar-collapse" id="mynavbar">
            <ul class="navbar-nav me-auto txt-small">
              <li class="nav-item ms-4">
                <a class="nav-link text-light  <?php if(basename($_SERVER['PHP_SELF'])=='index.php')?>" href="index.php">Home</a>
              </li>
              <li class="nav-item ms-4">
                <a class="nav-link text-light <?php if(basename($_SERVER['PHP_SELF'])=='index.php') echo 'active'?>" href="index.php">Form</a>
              </li>
              <li class="nav-item ms-4">
                <a class="nav-link text-light <?php if(basename($_SERVER['PHP_SELF'])=='phoneList.php') echo 'active'?>" href="phoneList.php">Phone List</a>
              </li>
              <li class="nav-item ms-4">
                <a class="nav-link text-light <?php if(basename($_SERVER['PHP_SELF'])=='brand.php') echo 'active'?>" href="brand.php">Brand</a>
              </li>
              <li class="nav-item ms-4">
                <a class="nav-link text-light <?php if(basename($_SERVER['PHP_SELF'])=='color.php') echo 'active'?>" href="color.php">Color</a>
              </li>
            </ul>
            <form class="d-flex" method="request" action="phoneList.php"> 
                <input id="seaech" style="transform: translateX(7px);" class="form-control me-2 txt-small text-primary" name="search" type="text" placeholder="Search product with name or date" value="<?php echo isset($_REQUEST['search']) ? htmlspecialchars($_REQUEST['search']) : ''; ?>">
                <button class="btn btn-primary txt-small" name="btnSearch" type="submit">Search</button>
                <a href="login.php" class="txt-small btn btn-secondary text-light ms-4">Log out</a>
            </form>
          </div>
        </div>
      </nav>
