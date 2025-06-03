<x-layouts.site>
    <div class="w-full mt-20 text-white">
        <h3 class="text-2xl font-extrabold mb-4">Thank you, purchase completed!</h3>

        <p class="text-xl">
            Purchase code: <strong> {{$order->code}}</strong> <br>
            Your purchase has been registered and is awaiting payment confirmation; as soon as the status changes, we will notify you by e-mail.
        </p>

    </div>
</x-layouts.site>
