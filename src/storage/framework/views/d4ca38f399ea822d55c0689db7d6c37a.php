<?php if (isset($component)) { $__componentOriginal6107cafe1a6b2bb3ae2fbdc60a313162 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal6107cafe1a6b2bb3ae2fbdc60a313162 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.layouts.auth','data' => ['style' => 'width: 35rem;']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('layouts.auth'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['style' => 'width: 35rem;']); ?>
     <?php $__env->slot('auth_part', null, []); ?> 
        <div class="">
            <h1 class="font-serif text-3xl font-bold text-primary">Register</h1>
            <p class="text-sm text-stone-500">Buat akun pertama anda</p>
        </div>

        <div class="">
            <form id="form_container" action="<?php echo e(route('register.store')); ?>" method="POST">
                <?php echo csrf_field(); ?>
                <div class="field_container grid grid-cols-2 gap-2.5">
                    <div class="usernameF_container mb-3.5">
                        <label for="name" class="block text-xs font-semibold text-stone-800 mb-1.5">Nama
                            pengguna</label>
                        <input id="username" name="name" type="text" autocomplete="username"
                            value="<?php echo e(old('name')); ?>"
                            class="w-full rounded-lg border border-stone-300 text-sm outline-none px-3 py-2 focus:border-primary focus:ring-1 focus:ring-[#2f5d3a]" />
                        <?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                            <p class="text-xs text-red-600"><?php echo e($message); ?></p>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>


                    <div class="passwordF_container mb-3.5">
                        <label for="f_pass" class="block text-xs font-semibold text-stone-800 mb-1.5">Kata
                            sandi</label>
                        <div class="relative">
                            <input id="f_pass" name="password" type="password" autocomplete="new-password"
                                class="w-full rounded-lg border border-stone-300 px-3 py-2 pr-16 text-sm outline-none focus:border-primary focus:ring-1 focus:ring-[#2f5d3a]" />

                            <i id="i_visibPass"
                                class="fa-solid fa-eye-slash absolute right-3 top-1/2 -translate-y-1/2"></i>
                        </div>
                        <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                            <p class="text-xs text-red-600"><?php echo e($message); ?></p>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>

                    <div class="confirmPasswordF_container mb-3.5">
                        <label for="fConfrm_pass" class="block text-xs font-semibold text-stone-800 mb-1.5">Ulangi kata
                            sandi</label>
                        <div class="relative">
                            <input id="fConfrm_pass" name="password_confirmation" type="password"
                                autocomplete="new-password"
                                class="w-full rounded-lg border border-stone-300 px-3 py-2 pr-16 text-sm outline-none focus:border-primary focus:ring-1 focus:ring-[#2f5d3a]" />
                            <i id="i_visibConfirmPass"
                                class="fa-solid fa-eye-slash absolute right-3 top-1/2 -translate-y-1/2"></i>
                        </div>
                    </div>

                    <div class="emailF_container mb-3.5">
                        <label for="email" class="block text-xs font-semibold text-stone-800 mb-1.5">Email</label>
                        <input id="email" name="email" type="email" autocomplete="email"
                            value="<?php echo e(old('email')); ?>"
                            class="w-full rounded-lg border border-stone-300 text-sm outline-none px-3 py-2 focus:border-primary focus:ring-1 focus:ring-[#2f5d3a]" />
                        <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                            <p class="text-xs text-red-600"><?php echo e($message); ?></p>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>

                    <div class="phoneF_container mb-3.5">
                        <label for="phone" class="block text-xs font-semibold text-stone-800 mb-1.5">Nomor HP</label>
                        <input id="phone" name="phone" type="tel" autocomplete="tel"
                            value="<?php echo e(old('phone')); ?>"
                            class="w-full rounded-lg border border-stone-300 text-sm outline-none px-3 py-2 focus:border-primary focus:ring-1 focus:ring-[#2f5d3a]" />
                        <?php $__errorArgs = ['phone'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                            <p class="text-xs text-red-600"><?php echo e($message); ?></p>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>

                    <div class="addressF_container mb-3.5">
                        <label for="address" class="block text-xs font-semibold text-stone-800 mb-1.5">Alamat</label>
                        <textarea id="address" name="address" autocomplete="street-address" rows="3"
                            class="w-full rounded-lg border border-stone-300 text-sm outline-none px-3 py-2 focus:border-primary focus:ring-1 focus:ring-[#2f5d3a] resize-y"></textarea>
                        <?php $__errorArgs = ['address'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                            <p class="text-xs text-red-600"><?php echo e($message); ?></p>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>
                </div>


                <button type="submit" name="btn_submit"
                    class="mt-2 w-full h-11 rounded-lg bg-secondary py-2.5 text-md font-medium text-white hover:bg-primary transition-colors cursor-pointer">
                    Register
                </button>
            </form>
        </div>
     <?php $__env->endSlot(); ?>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal6107cafe1a6b2bb3ae2fbdc60a313162)): ?>
<?php $attributes = $__attributesOriginal6107cafe1a6b2bb3ae2fbdc60a313162; ?>
<?php unset($__attributesOriginal6107cafe1a6b2bb3ae2fbdc60a313162); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal6107cafe1a6b2bb3ae2fbdc60a313162)): ?>
<?php $component = $__componentOriginal6107cafe1a6b2bb3ae2fbdc60a313162; ?>
<?php unset($__componentOriginal6107cafe1a6b2bb3ae2fbdc60a313162); ?>
<?php endif; ?>
<?php /**PATH C:\laragon\www\kandang\src\resources\views/auth/register.blade.php ENDPATH**/ ?>