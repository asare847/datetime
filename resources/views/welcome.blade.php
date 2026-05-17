<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bootstrap demo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
  </head>
  <body>
    <h1>Hello, world!</h1>

    <div class="container mt-4">
        <div class="row justify-content-center">
                <div class="col-md-5">
                    <h2>Heading</h2>
                    <form>
                        <div class="form-control mb-3">
                    
                            <select id="country_dd" class="form-control">
                                <option>Select Country</option>
                                @foreach($countries as $data)
                                <option value="{{$data->id}}">{{$data->name}}</option>
                                @endforeach
                            </select>
                    </div>

                    <div class="form-control mb-3">
                    
                            <select id="state_dd" class="form-control">
                                <option>***</option>
                                
                                <option value=""></option>
                                
                            </select>
                    </div>


                  <div class="form-control mb-3">
                    
                            <select id="city_dd" class="form-control">
                                <option>Select</option>
                                
                                <option value=""></option>
                                
                            </select>
                   </div>

                    </form>
                </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
  
<script src="https://code.jquery.com/jquery-4.0.0.min.js" integrity="sha256-OaVG6prZf4v69dPg6PhVattBXkcOWQB62pdZ3ORyrao=" crossorigin="anonymous"></script>

<script>
    $(function(){
         $.ajaxSetup({
                headers: {'X-CSRF-TOKEN': $('meta[name="csrf_token"]').attr('content')}
            });
            
        $('#country_dd').on('change',function(){
            var idCountry =  $('#country_dd').val()
            $('#state_dd').html(' ')
            $.ajax({
                url: "/api/fetch_state",
                method:'POST',
                dataType: 'json',
                data:{country_id:idCountry},
                success: function(response){
                    $('#state_dd').html('<option value=""> Select State</option>')
                    $.each(response.states,function(index,val){
                        $('#state_dd').append('<option value="'+val.id+'">'+val.name+'</option>')
                    })
                    $('#city_dd').html('<option value=""> Select City</option>')
                },
                error: function(errors){

                    console.log(errors)
                }

                
            })
        })


        $('#state_dd').on('change',function(){
            var idState =  $(this).val()
            $('#city_dd').html(' ')
            $.ajax({
                url: "/api/fetch_cities",
                method:'POST',
                dataType: 'json',
                data:{state_id:idState},
                success: function(response){
                    $('#city_dd').html('<option value=""> Select State</option>')
                    $.each(response.cities,function(index,val){
                        $('#city_dd').append('<option value="'+val.id+'">'+val.name+'</option>')
                    })
                    
                },
                error: function(errors){

                    console.log(errors)
                }

                
            })
        })
    })
</script>
</body>
</html>