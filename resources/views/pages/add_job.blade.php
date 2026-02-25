<html>
    <body>
         <center>
            <div style="text-align:right;">
          <a href="{{url('/admin_dashboard')}}">Dashboard|</a>
          <a href="{{url('/add_job')}}">Post Job|</a>
          <a href="{{url('/view_jobs')}}">Uploaded Jobs|</a>
           <form action="{{url('/logout')}}" method="post">
            @csrf
             <input type="submit" value="logout">
           </form>
          
          </div><br>
          <h1>Post Jobs</h1><br>
             @if($errors->any())
             <div style="color:red;">
                @foreach($errors->all() as $error)
                    <p>{{$error}}</p>
                @endforeach
            </div>
             @endif

          <form action="{{url('/post_job')}}" method="post">
            @csrf
            <div>
               <label>Title</label>
               <input type="text" name="title">  
            </div><br>
           
             <div>
               <label>Location</label>
               <input type="text" name="location">  
            </div><br>
             
             <div>
               <label>salary</label>
               <input type="text" name="salary">  
            </div><br>
             <div>
               <label>Description</label>
               <textarea name="description" id="" column="20" rows="4">

               </textarea> 
            </div><br>

            <div>
              
               <input type="submit" name="save" value="Add Job">  
            </div><br>
        </form>
        </center>

    </body>
</html>