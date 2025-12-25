<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Todo List</title>
    <link rel="stylesheet" href="{{ asset('css/todolistpage.css') }}"> 
    <script src="{{asset('js/app.js') }}" defer></script>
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
    <h3 id="addEvent">Create Task</h3>
    <main class="container">
      <div class="addEvent" id="createEvent">
        <form method="post" action="{{route('createtask')}}">
            @csrf   

            <section id="addEvent"> 
                <label for="inputName">Name</label>
                <!-- type: of data, name: data is given this name, placeholder: when empty, ghost text -->
                <input class="input" name="name" type="text" id="inputName" placeholder="John" required />

                <label for="eventDescription">Description</label>
                <input type="text" name="description" id="eventDescription" placeholder="Birthday-Party" required />

                <label for="eventDate">Date</label>
                <input type="date" name="date" id="eventDate" />

                <label for="eventTime">Time</label>
                <input type="time" name="time" id="eventTime"/>

                <!-- putting this inside the form tags, makes it so that when i press 
                    the reset button it will reset the input elements -->
                <input type="submit" value="Create Product">             
            </section>
        </form>
        <section id="eventContainer"></section>

        <div class="divDesign"></div>
      </div>
    </main>
  </body>
</html>
