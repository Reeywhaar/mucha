<!doctype html>
<html>
<head>
	<meta charset="UTF-8">
	<title>Log In</title>
	<base href="/">
	<link href="/backend/fav.png" rel="shortcut icon" type="image/png"/>
	<meta name="csrf-token" content="<?php echo csrf_token(); ?>">
	<style>
		html{
			font-family: Arial, sans-serif;
			min-width:100vw;
			min-height:100vh;
		}

		body{
			display:flex;
			justify-content:center;
			align-items:center;
			margin:0;
			padding-top:100px;
		}

		.login-form__form{
			width:500px;
			display:flex;
			flex-direction:column;
			background-color:hsl(0,0%,95%);
			box-shadow:0 0 2px rgba(0,0,0,.2);
			padding:20px;
		}

		.login-form__input{
			font-size:1em;
		}

		.login-form__input + .login-form__input{
			margin-top:.3em;
		}

		.login-form__label{
			display:flex;
			align-items:center;
		}

		.login-form__action{
			margin-top:1em;
		}

		.login-form__status:not(:empty){
			margin-top:1em;
		}
	</style>
</head>
<body>
	<div class="login-form">
		<form class="login-form__form" action="/users/login">
			<input class="login-form__input login-form__email"    type="text"     name="email" value="" placeholder="Email">
			<input class="login-form__input login-form__password" type="password" name="password" value="" placeholder="Password">
			<label class="login-form__label">
				<input class="login-form__remember" type="checkbox" checked>
				<span>
					Remember
				</span>
			</label>
			<div class="login-form__action">
				<input type="submit" value="Log In">
			</div>
			<div class="login-form__status"></div>
		</form>
	</div>
	<script>
		const token = document.head.querySelector("meta[name='csrf-token']").content;

		function logIn(email, password, remember = true){
			return fetch("/api/users/login", {
				method: "POST",
				credentials: "same-origin",
				body: JSON.stringify({
					email: email,
					password: password,
					remember: remember,
				}),
				headers: {
					"X-CSRF-TOKEN": token,
					"Accept": "application/json",
					"Content-Type": "application/json",
				}
			}).then(resp => {
				if(resp.status < 200 || resp.status >= 300){
					return resp.json().then(data => {
						throw new Error(data.error);
					});
				};
				return null;
			});
		}

		const form = document.querySelector(".login-form__form");
		form.addEventListener("submit", function(e){
			e.preventDefault();
			const email = document.querySelector(".login-form__email").value;
			const password = document.querySelector(".login-form__password").value;
			const remember = document.querySelector(".login-form__remember").checked;
			document.querySelector(".login-form__status").innerText = "...";
			logIn(email, password, remember).then(resp => {
				document.querySelector(".login-form__status").innerText = "Success!";
				location.replace("/dashboard");
			}).catch(e => {
				document.querySelector(".login-form__status").innerText = e.message;
			});
		});
	</script>
</body>
</html>