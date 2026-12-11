<!-- navbar -->
<nav class="navbar navbar-expand-lg bg-danger" data-bs-theme="dark">
    <div class="container-fluid">
          <!-- logo -->
          <a class="navbar-brand" href="#">
              <img src="/ninjago/logo.svg" alt="ninjago logo" style="filter: brightness(0) invert(1);">
              <b>Blog</b>
          </a>

          <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
              <span class="navbar-toggler-icon"></span>
          </button>

          <!-- 3 navlinks -->
          <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
              <ul class="navbar-nav">
                <li class="nav-item">
                      <a class="nav-link" aria-current="page" href="{{route('userList.show')}}">Users</a>
                </li>
                <li class="nav-item">
                      <a class="nav-link" aria-current="page" href="{{route('create.show')}}">New Blog</a>
                </li>
                <li class="nav-item">
                      <a class="nav-link" aria-current="page" href="{{route('blogs.show')}}">Blogs</a>
                </li>

                <li class="nav-item">
                      <a class="nav-link" aria-current="page" href="{{route('pricing.show')}}">Pricing</a>
                </li>
              </ul>
          </div>
    </div>
</nav>