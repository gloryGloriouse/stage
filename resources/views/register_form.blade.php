<h1>Register</h1>
<form method="POST" action="{{url('register')}}" enctype="multipart/form-data">
    @csrf
    <h1>Register</h1>
    <label>First name</label>
    <input type="text" name="first_name">

    <label>Last name</label>
    <input type="text" name="last_name">

    <label>Email</label>
    <input type="text" name="email">

    <label>Password</label>
    <input type="text" name="password">

    <button type="submit" class="bg-green-500" >Submit</button>

</form>