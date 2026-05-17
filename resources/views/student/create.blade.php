<!DOCTYPE html><html lang="en"><head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>jQuery UI Datepicker - Default functionality</title>
  

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>


  <link rel="stylesheet" href="https://code.jquery.com/ui/1.14.2/themes/base/jquery-ui.css">
  
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/glyphicons-halflings@1.9.1/css/glyphicons-halflings.min.css">

  <script src="https://code.jquery.com/jquery-3.7.1.js"></script>
  <script src="https://code.jquery.com/ui/1.14.2/jquery-ui.js"></script>
  <style>
    #datepicker{
    margin-bottom: 10px;
    }

  </style>
  <script>
  $( function() {
    $( "#datepicker" ).datepicker(
        {
            dateFormat: 'dd-mm-yy',
            changeMonth: true,
            changeYear: true,
            showOn: "both",
            buttonText: "<i class='glyphicon glyphicon-calendar'></i>",
        }
    );
  } );
  </script>
</head>
<body>
<div class="container mt-4">
    <div class="row justify-content-center">
        <form id="studentForm">
                    <div class="col-md-5">  
                        <p>Date: <input type="text" id="datepicker" name="birth_date" class="form-control"></p>
                    </div>
            <div>
                <button class ="btn btn-primary" id="sBtn">submit</button>
            </div>
        </form>
 </div>

</div>
 <script>

        $(function(){

             $.ajaxSetup({
                headers: {'X-CSRF-TOKEN': $('meta[name="csrf_token"]').attr('content')}
            });
            var form = $('#studentForm')[0]
           

            $('#sBtn').on('click',function(e){
                e.preventDefault()
                var formData = new FormData(form);
                $.ajax({
                    url: '/student/store',
                    method: 'POST',
                    processData: false,
                    contentType: false,
                    data:formData,
                    success: function(response){
                    console.log(response)
                    },
                    error: function(){

                    }
                })

            })
        })

 </script>
</body></html>