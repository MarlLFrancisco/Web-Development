@extends('template.main')

@section('title', "Create Form")

@section('content')
     <h1> Create Page </h1>

     <!-- container div with 3 divs -->
     <div class = "row"> 
          <div class = "col-md-12 col-lg-12 col-sm-12"> 
               <form method="POST" action="{{route('user.submit')}}">
                    @csrf
                    
                    <div class="form-group">
                         <label for="exampleInputFirstName"> First Name </label>
                         <input type="text" name="first_name" class="form-control" id="exampleInputFirstName">
                    </div>

                    <div class="form-group">
                         <label for="exampleInputMiddleName"> Middle Name </label>
                         <input type="text" name="middle_name" class="form-control" id="exampleInputMiddleName">
                    </div>

                    <div class="form-group">
                         <label for="exampleInputLastName"> Last Name </label>
                         <input type="text" name="last_name" class="form-control" id="exampleInputLastName">
                    </div>

                    <div class="form-group">
                         <label for="exampleInputEmail"> Email </label>
                         <input type="email" name="email" class="form-control" id="exampleInputEmail">
                    </div>

                    <div class="form-group">
                         <label for="exampleInputBirthDate"> Birth Date </label>
                         <input type="date" name="birth_date" class="form-control" id="exampleInputBirthDate">
                    </div>

                    <div class="form-group">
                         <label for="exampleStatus"> Status </label>
                         <select class="form-select" name="status" aria-label="Default select example">
                              <option selected></option>
                              @foreach($statuses as $status)
                                   <option value="{{$status->id}}">
                                        {{$status->display_name}}
                                   </option>
                              @endforeach
                         </select>
                    </div>
                    
                    <div class="form-group">
                         <button type="submit" class="btn btn-primary"> Submit </button>
                    </div>
               </form>
          </div>

          <!-- <div class = "bg-danger col-md-4 col-lg-6 col-sm-3"> div2</div>
          <div class = "bg-warning col-md-4 col-lg-6 col-sm-3"> div3</div> -->
     </div>


     <!-- Primaty btn w android inside 
     <button type="button" class="btn btn-primary">
           Android2 icon (bi means bootstrap icon) 
          <i class="bi bi-android2" style="color:green; font-size:100px" ></i>
          Primary
     </button> -->
@endsection

@section('styles')
     <!-- 'connect' to custom design css -->
     <!-- asset() is helper for correct file path-->
     <link rel= "stylesheet" href= "{{asset('resources/css/custom-design.css')}}" />
@endsection