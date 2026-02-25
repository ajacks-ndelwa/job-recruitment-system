<html>
    <body>
         <center>
            <div style="text-align:right;">
          <a href="{{url('/home')}}">Home|</a>
          <a href="{{url('/vacancy')}}">Vacancy|</a>
          <a href="{{url('/register')}}">Register|</a>
          <a href="{{url('/login')}}">Login</a>
          </div><br>

          
          <h1>View Jobs</h1><br>
            <table border="1">
               <tr>
                <td>#</td>
                <td>Title</td>
                <td>Description</td>
               </tr>
               @foreach($jobs as $job)
                <tr>
                    <td><strong>{{$job->id}}</td>
                    <td><strong>Title:</strong>{{$job->id}}</strong></td>
                    <td><strong>
                       <strong><p>Qualifications:</strong> {{$job->description}}</p>
                       <strong><p>Location: </strong>{{$job->location}}</p>
                       <strong><p>Salary:</strong> {{$job->salary}}</p>
                       <p><a href="">Apply</a></p>
                   </td>
                </tr>

               @endforeach

            </table>

        </center>

    </body>
</html>