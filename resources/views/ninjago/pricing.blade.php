@extends('template.main')

@section('title', "Ninjago: Pricing")

@section('content')
     <!-- Whole Page -->
     <div class="container py-4">
          <div class="row">
               <!-- Col 1 -->
               <div class="col-sm-12 col-md-5 col-lg-4">
                    <div class="p-5 border border-dark border-3 shadow-lg rounded-3">
                         <!-- c1r1 - email -->
                         <div class="mb-3 row">
                              <label for="staticEmail" class="col-sm-5 col-form-label">Email:</label>
                              <div class="col-sm-7">
                                   <input type="email" class="form-control border-dark border-3" id="inputEmail">
                              </div>
                         </div>

                         <!-- c1r2 - pass -->
                         <div class="mb-3 row">
                              <label for="inputPassword" class="col-sm-5 col-form-label">Password:</label>
                              <div class="col-sm-7">
                                   <input type="password" class="form-control border-dark border-3" id="inputPassword">
                              </div>
                         </div>

                         <!-- c1r3 - login & forgot pass -->
                         <div class="row mt-4">
                              <div class="col-9 offset-3 d-flex align-items-center gap-3">
                                   <button type="button" class="btn btn-secondary border-dark border-3">Login</button>
                                   <a href="#">Forgot password?</a>
                              </div>
                         </div>
                    </div>
               </div>

               <!-- Col 2 -->
               <div class="col-sm-12 col-md-7 col-lg-8 px-5">
                    <!-- c2r1 - Pricing -->
                    <div class="text-center py-3">
                         <h2>Pricing</h2>
                         <p>Educational purposes only. LEGO&reg; and NINJAGO&reg; 
                              are trademarks of the LEGO Group. Lorem ipsum dolor sit amet, 
                              consectetur adipiscing elit, 
                              sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. 
                              Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris 
                              nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in 
                              reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla 
                              pariatur. Excepteur sint occaecat cupidatat non proident, sunt in 
                              culpa qui officia deserunt mollit anim id est laborum.
                         </p>
                    </div>     

                    <!-- c2r2 - 6 img boxes -->
                    <div class="row g-3 mb-4 text-center">
                         <!-- c2r2r1 - main 3 -->
                         <div class="col-xl-4 col-lg-4 col-md-6 col-sm-6">
                              <img src="/ninjago/kai.webp" class="img-fluid border border-dark border-3 shadow-lg rounded-3" 
                              style="max-height: 175px;" alt="kai img">
                         </div>
                         <div class="col-xl-4 col-lg-4 col-md-6 col-sm-6">
                              <img src="/ninjago/jay.jpg" class="img-fluid border border-dark border-3 shadow-lg rounded-3" 
                              style="max-height: 175px;" alt="jay img">
                         </div>
                         <div class="col-xl-4 col-lg-4 col-md-6 col-sm-6">
                              <img src="/ninjago/cole.jpg" class="img-fluid border border-dark border-3 shadow-lg rounded-3" 
                              style="max-height: 175px;" alt="cole img">
                         </div>

                         <!-- c2r2r2 - other 3 -->
                         <div class="col-xl-4 col-lg-4 col-md-6 col-sm-6">
                              <img src="/ninjago/lloyd.jpg" class="img-fluid border border-dark border-3 shadow-lg rounded-3" 
                              style="max-height: 175px;" alt="lloyd img">
                         </div>
                         <div class="col-xl-4 col-lg-4 col-md-6 col-sm-6">
                              <img src="/ninjago/nya.webp" class="img-fluid border border-dark border-3 shadow-lg rounded-3" 
                              style="max-height: 175px;" alt="nya img">
                         </div>
                         <div class="col-xl-4 col-lg-4 col-md-6 col-sm-6">
                              <img src="/ninjago/zane.webp" class="img-fluid border border-dark border-3 shadow-lg rounded-3" 
                              style="max-height: 175px;" alt="zane img">
                         </div>
                    </div>

               
                    <!-- c2r3 - plans table -->
                    <div class="row text-center">
                         <h4>Compare Plans</h4>

                         <table class="table table-hover">
                              <thead>
                                   <tr>
                                        <th scope="col"></th>
                                        <th scope="col">Free</th>
                                        <th scope="col">Pro</th>
                                        <th scope="col">Enterprise</th>
                                   </tr>
                              </thead>

                              <tbody>
                                   <tr>
                                        <th scope="row" style="text-align:left">Public</th>
                                        <td>✔</td>
                                        <td>✔</td>
                                        <td>✔</td>
                                   </tr>
                                   <tr>
                                        <th scope="row" style="text-align:left">Private</th>
                                        <td>✔</td>
                                        <td>✔</td>
                                        <td></td>
                                   </tr>
                                   <tr>
                                        <th scope="row" style="text-align:left">Permissions</th>
                                        <td></td>
                                        <td>✔</td>
                                        <td>✔</td>
                                   </tr>
                              </tbody>
                         </table>
                    </div>
               </div>
          </div>
     </div>
@endsection

@section('styles')
     <!-- my custom font -->
     <link href="https://db.onlinewebfonts.com/c/e695a2b548e145591a266fc50eb492e0?family=Regular" 
          rel="stylesheet" type="text/css"/>
          
     <style>
          .container, .navbar {
               font-family: 'Regular', 'Lego Typewell', system-ui, sans-serif;
          }
     </style>
@endsection

@section('oldnavbar')
     <!-- NavBar -->
     <nav class="navbar navbar-expand-lg bg-danger" data-bs-theme="dark">
          <div class="container-fluid">
               <!-- logo -->
               <a class="navbar-brand" href="#">
                    <img src="/ninjago/logo.svg" alt="ninjago logo" style="filter: brightness(0) invert(1);">
               </a>
               <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
               </button>

               <!-- 4 navlinks -->
               <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
                    <ul class="navbar-nav">
                    <li class="nav-item">
                         <a class="nav-link" aria-current="page" href="#">Home</a>
                    </li>
                    <li class="nav-item">
                         <a class="nav-link" href="#">Features</a>
                    </li>
                    <li class="nav-item">
                         <a class="nav-link disabled" aria-disabled="true">Enterprise</a>
                    </li>
                    <li class="nav-item">
                         <a class="nav-link" href="#">Support</a>
                    </li>
                    <li class="nav-item">
                         <a class="nav-link active" href="#">Pricing</a>
                    </li>
                    </ul>
               </div>
          </div>
     </nav>
@endsection