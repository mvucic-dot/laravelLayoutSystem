@extends("layout")

@section("pageTitle")
    Home page
@endsection

@section("pageContent")

<div class="container">
  <h1>Welcome</h1>
    <p>The current time is {{ date("h:i:s") }}</p>
</div>
    
@endsection