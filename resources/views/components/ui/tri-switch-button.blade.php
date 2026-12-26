<div data-component="tri-switch" role="tri-switch" aria-disabled="false" :data-tone="$tone->value" data-active="neutral" class="group tone-border-v2 tone-bg rounded-4xl overflow-hidden ">
    <div data-container class="flex gap-0.5 rounded-4xl">
        <span data-ts="off" class="p-1 text-[10px] group-aria-disabled:cursor-not-allowed group-data-[active=off]:tone-bg-solid cursor-pointer group-data-[active=off]:text-white group-data-[active=off]:text-[11px] font-bold transition-all ">OFF</span>

        <span data-ts="neutral" class="p-1 text-[10px] group-aria-disabled:cursor-not-allowed group-data-[active=neutral]:tone-bg-solid cursor-pointer group-data-[active=neutral]:text-white group-data-[active=neutral]:text-[11px] font-bold transition-all "><i class="fa-solid fa-circle-dot"></i></span>
        
        <span data-ts="on" class="p-1 text-[10px] group-aria-disabled:cursor-not-allowed group-data-[active=on]:tone-bg-solid cursor-pointer group-data-[active=on]:text-white group-data-[active=on]:text-[11px] font-bold transition-all ">ON</span>
    </div>
</div>