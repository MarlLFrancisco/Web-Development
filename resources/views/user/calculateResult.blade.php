@extends('template.main')

@section('title', "Calculate Result")

@section('content')
     <div class="card" style="width: 18rem;">
          <div class="card-body">
               <h5 class="card-title">ADDITION</h5>
               <h6 class="card-subtitle mb-2 text-body-secondary">Card subtitle</h6>
               <p class="card-text">{{ $sum }}</p>
               <a href="#" class="card-link">Card link</a>
               <a href="#" class="card-link">Another link</a>
          </div>
     </div>

     <div class="card" style="width: 18rem;">
          <div class="card-body">
               <h5 class="card-title">SUBTRACTION</h5>
               <h6 class="card-subtitle mb-2 text-body-secondary">Card subtitle</h6>
               <p class="card-text">{{ $diff }}</p>
               <a href="#" class="card-link">Card link</a>
               <a href="#" class="card-link">Another link</a>
          </div>
     </div>

     <div class="card" style="width: 18rem;">
          <div class="card-body">
               <h5 class="card-title">MULTIPLICATION</h5>
               <h6 class="card-subtitle mb-2 text-body-secondary">Card subtitle</h6>
               <p class="card-text">{{ $prod }}</p>
               <a href="#" class="card-link">Card link</a>
               <a href="#" class="card-link">Another link</a>
          </div>
     </div>

     <div class="card" style="width: 18rem;">
          <div class="card-body">
               <h5 class="card-title">DIVISION</h5>
               <h6 class="card-subtitle mb-2 text-body-secondary">Card subtitle</h6>
               <p class="card-text">{{ $quot }}</p>
               <a href="#" class="card-link">Card link</a>
               <a href="#" class="card-link">Another link</a>
          </div>
     </div>
@endsection