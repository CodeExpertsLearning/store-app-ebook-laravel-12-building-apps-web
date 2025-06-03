<x-layouts.site>
    <div class="flex justify-center items-center">

        <div class="w-[690px] p-5 rounded bg-black shadow shadow-purple-600">
            <h2 class="w-full text-center mb-4 text-2xl font-extrabold text-white">Experts Store</h2>
            <form action="{{ route('register.store') }}" method="post">
                @csrf
                <div class="w-full mb-6">
                    <label for="name" class="text-white mb-2">Full Name</label>
                    <input type="text" name="name" id="name" placeholder="Full Name..." required
                        class="w-full p-2 rounded border border-gray-900 text-white">
                    @error('name')
                        <div class="w-full mt-2 p-2 rounded border border-red-900 bg-red-400 text-red-900">{{$message}}</div>
                    @enderror
                </div>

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

                <div class="w-full mb-6">
                    <label for="password_confirmation" class="text-white mb-2">Confirm Password</label>
                    <input type="password" name="password_confirmation" id="password_confirmation" placeholder="Confirm your password..."
                        class="w-full p-2 rounded border border-gray-900 text-white">

                    @error('password_confirmation')
                        <div class="w-full mt-2 p-2 rounded border border-red-900 bg-red-400 text-red-900">{{$message}}</div>
                    @enderror
                </div>

                <button
                    class="py-2 px-4 text-thin text-xl cursor-pointer rounded border border-purple-900 bg-black text-purple-900 hover:bg-purple-900 hover:text-white transition ease-in-out duration-300">
                Sign up
                </button>
            </form>

            <a href="{{route('login')}}" class="block mt-4 text-white hover:underline hover:font-bold">Already have an account? Click here!</a>
        </div>
    </div>
</x-layouts.site>
