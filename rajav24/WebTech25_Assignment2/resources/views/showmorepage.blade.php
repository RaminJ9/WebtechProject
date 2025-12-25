<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="{{ asset('css/showmorepage.css') }}">
    <script></script>
</head>
<body>
    <header class="homePageNavBar">
      <div>
        <a href="{{route('homepage')}}">
          <img
            src="{{asset('images/calender-png-homebutton1.png')}}"
            id="imageIdHomebutton"
            alt=""
          />
        </a>
      </div>

      <div>
        <p id="nameOfSite">The Todo List</p>
      </div>

      <div>
        <a href="{{route('accountpage')}}">
          <img id="login" src="{{asset('images/user-account.png')}}" alt="" />
        </a>
      </div>
    </header>

    <h1 class="header">See full information about the Task</h1>
    <h2 class="header">{{$task->name}}</h2>
    <main id="container">
        <h3>Date of Task:</h3>
        <p>{{$task->date}}</p>
        
        <h3>Time of Task:</h3>
        <p>{{$task->time}}</p>   
        <br>
        <br>
        <h3>Task Description</h3>
        <p>{{$task->description}}</p>
    </main>

</body>
</html>