@extends('template.main')

@section('title', $title ?? 'Edit')

@section('content')
     @if(isset($editsId, $editsName))  
          <p> User Edits: {{ $editsId }} {{ $editsName }} </p> 
     @elseif(isset($id, $name))
         <div class ="register-form">
               <!-- curly brace by blade, allows to print in html -->
               <!-- adding inline css (separator is ;) -->
               <h1 style = "color: red; font-family: CURSIVE"> edit id: {{ $id }} </h1> 

               <!-- for multi parameter -->  
               <h1> {{ $name }} </h1>

               <!-- from bootstrap forms control -->
               <div class="mb-3 register-form">
                    <label for="exampleFormControlInput1" class="form-label">Email address</label>
                    <!-- id change from exampleFormControlInput1 to emailAddress -->
                    <!-- style color black interfering with regisform color green -->
                    <input type="email" style="color:black "class="form-control" id="emailAddress" placeholder="name@example.com">
               </div>
               <div class="mb-3">
                    <label for="exampleFormControlTextarea1" class="form-label">Example textarea</label>
                    <textarea class="form-control" id="exampleFormControlTextarea1" rows="3"></textarea>
               </div>
          </div>     
     @elseif(isset($id))
          <!-- route('alias') - provided by laravel, input alias inside, avoids coding the url hecticly -->
          <a href = "{{ route('userID', $id) }}">  User Page </a>
     @elseif(isset($userId))  
          <p> User ID: {{ $userId }} </p>       
     @endif 
@endsection

@section('styles')
     <style> 
          /* for particular html element (ID) */
          #emailAddress {
               color: green;
               font-size: 40px;
          }

          /* for multiple html tags (CLASS) */
          .register-form {
               background-color: lightblue;
               color: green;
          }

          /* for specific html (TAGS) */
          h1 {
               font-style: italic;
               text-decoration: line-through;
          }
     </style>
@endsection