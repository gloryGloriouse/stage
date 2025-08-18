<form method="POST" action="{{url('login')}}">
    @csrf<h1>Login</h1>
    <label>Email</label>
    <input type="text" name="email">

    <label >Password</label>
    <input type="text" name="password">

    <button type="submit">Submit</button>

</form>