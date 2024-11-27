<?php 
session_start();
echo '<nav class="navbar navbar-expand-lg bg-body-tertiary">
    <div class="container-fluid">

      <a class="navbar-brand" href="index.html">
        <img src="./homepage images/logo.png" alt="Logo" width="" height="45vh" class="d-inline-block align-text-top">
      </a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent"
        aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarSupportedContent">
        <ul class="navbar-nav me-auto mb-2 mb-lg-0">
          <li class="nav-item">
            <a class="nav-link active" aria-current="page" href="index.html">Home</a>
          </li>

          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle active" href="#" role="button" data-bs-toggle="dropdown"
              aria-expanded="false">
              Courses
            </a>
            <ul class="dropdown-menu">
              <li><a class="dropdown-item" href="#">Computer Science</a></li>
              <li><a class="dropdown-item" href="#">Electronics And Telecommunication</a></li>
              <li><a class="dropdown-item" href="#">Information Technolody</a></li>
            </ul>
          </li>
          <li class="nav-item">

            <a class="nav-link active" href="#">Blog</a>
          </li>
        </ul>


        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
          <button class="btn btn-primary me-md-2" type="button" >Welcome:'.$user.'
              </button>
          
        </div>
      </div>
    </div>
  </nav>';
  include '../signin/login.php';
  include '../signin/signin.php';
  ?>