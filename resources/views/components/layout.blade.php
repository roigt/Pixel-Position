<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Pixel Positions</title>
    <link
        href="https://fonts.googleapis.com/css2?family=Hanken+Grotesk:wght@400;500;600&display=swap"
        rel="stylesheet">
    @vite(['resources/css/app.css','resources/js/app.js'])
</head>
<body class="bg-blacker text-white font-hanken-grotesk pb-3">
    <div class="px-10">
        <nav class="flex justify-between items-center  py-4 border-b border-white/20">
            <div>
                <a href="/">
                    <img src="{{Vite::asset('resources/images/logo.svg')}}" alt=""/>
                </a>
            </div>
            <div class="space-x-4 font-bold">
                <a href="#">Jobs</a>
                <a href="#">Careers</a>
                <a href="#">Salaries</a>
                <a href="#">Companies</a>
            </div>
            @auth
                <div class="space-x-3 font-bold ">
                    <a href="/jobs/create">Post a Job</a>
                    <x-forms.button form="logOut" type="submit" class="hover:cursor-pointer">Log Out</x-forms.button>
                </div>
            @endauth

            @guest
                <div class="space-x-4 font-bold">
                    <a href="{{route('registeredUser.create')}}">Sign Up</a>
                    <a href="{{route('session.create')}}">Log In</a>
                </div>
            @endguest

        </nav>

        <main class="mt-10 max-w-[986px] mx-auto">
            {{$slot}}
        </main>
    </div>
     <x-forms.form action="{{route('session.destroy')}}" method="POST" class="hidden" id="logOut">
         @method('DELETE')
     </x-forms.form>
</body>
</html>
