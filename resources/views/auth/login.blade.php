<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Login - Admin Panel</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-fixed bg-gradient-to-b from-10% to-80% from-purple-800 to-black">

    <div class="w-full h-full absolute flex justify-center items-center">

        <div class="w-[390px] p-5 rounded bg-black shadow shadow-purple-600">
            <h2 class="w-full text-center mb-4 text-2xl font-extrabold text-white">Experts Store</h2>
            <form action="{{ route('login') }}" method="post" novalidate>
                @csrf
                <div class="w-full mb-6">
                    <label for="email" class="text-white mb-2">E-mail</label>
                    <input type="email" name="email" id="email" placeholder="Your e-mail..." required
                        class="w-full p-2 rounded border border-gray-900 text-white">
                    @error('email')
                        <div class="w-full mt-2 p-2 rounded border border-red-900 bg-red-400 text-red-900">{{$message}}</div>
                    @enderror
                </div>

                <div class="w-full mb-6">
                    <label for="password" class="text-white mb-2">Password</label>
                    <input type="password" name="password" id="password" placeholder="Your password..."
                        class="w-full p-2 rounded border border-gray-900 text-white">

                    @error('password')
                        <div class="w-full mt-2 p-2 rounded border border-red-900 bg-red-400 text-red-900">{{$message}}</div>
                    @enderror
                </div>

                <div class="w-full mb-6 flex gap-x-4">
                    <input type="checkbox" name="rememberme" id="rememberme" class="p-2 rounded border border-gray-900">
                    <label for="rememberme" class="text-white">Remember me</label>
                </div>

                <button
                    class="py-2 px-4 text-thin text-xl cursor-pointer rounded border border-purple-900 bg-black text-purple-900 hover:bg-purple-900 hover:text-white transition ease-in-out duration-300">Log in</button>
            </form>

            <a href="{{route('register.index')}}" class="block mt-4 text-white hover:underline hover:font-bold">Don't have an account? Click here!</a>
        </div>
    </div>
</body>

</html>
