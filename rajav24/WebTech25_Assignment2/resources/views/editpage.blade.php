<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Todo List</title>
    <link rel="stylesheet" href="{{ asset('css/todolistpage.css') }}">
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

    <h1 id="title">Todo List</h1>
    <h3 id="addEvent">Edit Task</h3>
    <main class="container">
      <div class="addEvent" id="createEvent">
        <form method="post" action="{{ route('updatetask', ['task' => $task])}}">
            @csrf
            @method('put') <!-- i have to say methoe('put'), since html only supports POST and GET, i will have to say which method it is down here, unless its POST or GET, otherwise it will go to GET automatically and an error will occur -->
            <section id="addEvent"> 
                <label for="inputName">Name</label>
                <!-- type: of data, name: data is given this name, placeholder: when empty, ghost text -->
                <input class="input" name="name" type="text" id="inputName" placeholder="John" required value="{{$task->name}}" />

                <label for="eventDescription">Description</label>
                <input type="text" name="description" id="eventDescription" placeholder="Birthday-Party" required value="{{$task->description}}" />

                <label for="eventDate">Date</label>
                <input type="date" name="date" id="eventDate" value="{{$task->date}}" />

                <label for="eventTime">Time</label>
                <input type="time" name="time" id="eventTime" value="{{$task->time}}" />

                <!-- putting this inside the form tags, makes it so that when i press 
                    the reset button it will reset the input elements -->
                <input type="submit" value="Update task information">             
            </section>
        </form>
        <div class="divDesign"></div>
      </div>
    </main>
  </body>
</html>
