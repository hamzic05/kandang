<div id="delete_modal" class="hidden fixed inset-0 z-[999] items-center justify-center bg-black/40 backdrop-blur-[2px] p-4">
    <x-admin.cardv2 class="flex flex-col items-center gap-3 w-full max-w-md shadow-[0_8px_30px_rgba(0,0,0,0.18)]">        
        <x-ui.stat :icon="$icon" :value="$actName" :label="$message" :tone="$tone" class="flex flex-col items-center gap-1 text-xl"></x-ui.stat>

        <x-slot:footer>
            <div class="flex gap-5">
                <x-ui.div_button id="cancle" name="Batal"/>
                <x-ui.button label="Konfirmasi" :tone="$tone" class="text-white"/>
            </div>
        </x-slot:footer>
    </x-admin.cardv2>
</div>