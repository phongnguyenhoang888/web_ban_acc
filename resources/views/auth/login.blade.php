@extends('Admin.layouts_admin.main')

@section('content')
<section id="form"><!--form-->
		<div class="container">
			<div class="row">
				<div class="col-sm-4 col-sm-offset-1">
					<div class="login-form"><!--login form-->
						<h2>Login to your account</h2>
						<form method="POST">
							@csrf
							<input type="email" name="email" placeholder="Email Address" />
							<input type="password" name="password" placeholder="pass" />
							<span>
								<input type="checkbox" name="remember_me" class="checkbox"> 
								Keep me signed in
							</span>
							<button type="submit" name="submit" class="btn btn-default">Login</button>
							@if ($errors->has('err'))
                              <div class="alert alert-danger">
                                  {{ $errors->first('err') }}
                              </div>
                          @endif
							<button type="submit" class="btn btn-default"><a href="">Register</a></button>
						</form>
					</div><!--/login form-->
				</div>
				
			</div>
		</div>
	</section><!--/form-->
@endsection
