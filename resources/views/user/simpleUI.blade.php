<!DOCTYPE html>
<html lang="en">
<head>
     <meta charset="UTF-8">
     <meta name="viewport" content="width=, initial-scale=1.0">
     <title>Simple UI</title>

     @vite(['resources/sass/app.scss', 'resources/js/app.js'])

</head>
<body>
     <div class="container p-5">
          <form method="POST" action="{{route('compute.submit')}}">
               @csrf
               <div class="row py-3 col-4">
                    <label>First Number:</label>
                    <input type="number" id="firstNumber" name="first_number">
               </div>
               
               <div class="row py-3 col-4">
                    <label>Second Number:</label>
                    <input type="number id="secondNumber" name="second_number"">
               </div>

               <div class="row py-3 col-2">
                    <button type="submit" class="btn btn-primary">
                         Submit
                    </button>
               </div>
          </form>     
     </div>
</body>
</html>