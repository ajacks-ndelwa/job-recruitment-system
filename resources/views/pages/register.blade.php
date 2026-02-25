<html>
    <body>
         <center>
            <div style="text-align:right;">
           <a href="{{url('/home')}}">Home|</a>
           <a href="{{url('/vacancy')}}">Vacancy|</a>
           <a href="{{url('/register')}}">Register|</a>
           <a href="{{url('/login')}}">Login</a>
          </div><br>

          <h1>Registartion Page</h1><br>
             @if($errors->any())
             <div style="color:red;">
                @foreach($errors->all() as $error)
                    <p>{{$error}}</p>
                @endforeach
            </div>
             @endif

          <form action="{{url('/add_register')}}" method="post">
            @csrf
            <div>
               <label>Name</label>
               <input type="text" name="name">  
            </div><br>
           
             <div>
               <label>Email</label>
               <input type="email" name="email">  
            </div><br>
             <div>
                <label>Role</label>
               <select name="role">
                <option value="------">------</option>
                <option value="panelist">panelist</option>
                <option value="admin">admin</option>
                <option value="candidate">candidate</option>
                </select>
            </div><br>
             <div>
               <label>password</label>
               <input type="password" name="password">  
            </div><br>

            <div>
              
               <input type="submit" name="save" value="Register">  
            </div><br>
        </form>
        </center>

    </body>
</html>