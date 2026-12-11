<!-- my custom font -->
<link href="https://db.onlinewebfonts.com/c/e695a2b548e145591a266fc50eb492e0?family=Regular" 
     rel="stylesheet" type="text/css"/>
     
<style>
     .container, .navbar {
          font-family: 'Regular', 'Lego Typewell', system-ui, sans-serif;
     }

     h1 {
          color: red;
          font-weight: 700;
     }

     /* MOBILE (default) */
          /* 'Blog' size and 3 links */
          .navbar {
               --bs-navbar-brand-font-size: 1.5rem;
               --bs-nav-link-font-size: 0.9rem;
          }
  
          /* Ninjago svg size */
          .navbar-brand svg, .navbar-brand img {
               height: 32px;
               width: auto;
          }
     
     /* DESKTOP & PLUS */
     @media (min-width: 992px) {
          .navbar {
               --bs-navbar-brand-font-size: 3rem;
               --bs-nav-link-font-size: 1.15rem;
          }  

          .navbar-brand svg, .navbar-brand img {
               height: 62px;
               width: auto;
          }
     }
</style>