<div class="fixed z-50 inset-0 overflow-y-auto ease-out duration-400">
    <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
        <div class="fixed inset-0 transition-opacity">
            <div class="absolute inset-0 bg-gray-500 opacity-75"></div>
        </div>

        
        <span class="hidden sm:inline-block sm:align-middle sm:h-screen"></span>

        <div class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full dark:bg-gray-900"
            role="dialog" aria-modal="true" aria-labelledby="modal-headline">
            <div class="flex justify-between items-center p-4 md:p-5 mb-1 rounded-t border-b dark:border-gray-600">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white">
                    {{ $oficial_id ? 'Editar oficial' : 'Crear oficial' }}
                </h3>
                <button wire:click="closeModal()" type="button"
                    class="text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm p-1.5 ml-auto inline-flex items-center dark:hover:bg-gray-600 dark:hover:text-white">
                    <svg aria-hidden="true" class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"
                        xmlns="http://www.w3.org/2000/svg">
                        <path fill-rule="evenodd"
                            d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z"
                            clip-rule="evenodd"></path>
                    </svg>
                    <span class="sr-only">Close modal</span>
                </button>
            </div>
            <form class="p-4 md:p-5">
                <div class="mb-5">
                    <div class="flex">
                        <label class="mb-3 block text-base font-medium text-gray-700 dark:text-gray-300"
                            for="file_input">Fotografía del oficial:</label>
                        @if ($foto instanceof \Illuminate\Http\UploadedFile)
                            <img class="rounded-sm p-2 ml-8 w-42 h-36 object-cover " src="{{ $foto->temporaryUrl() }}"
                                alt="Extra large avatar">
                        @else
                            <p></p>
                        @endif
                    </div>
                    <input wire:model="foto"
                        class="block w-full text-lg text-gray-900 border border-gray-300 rounded-lg cursor-pointer bg-gray-50 dark:text-gray-400 focus:outline-none dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400"
                        aria-describedby="file_input_help" id="file_input" type="file">
                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-300" id="file_input_help">PNG ó JPG (MAX.
                        800x400px).
                    </p>

                </div>

               @if(!$oficial_id)
                    <div class="mb-4">
                        <label for="user_email" class="block text-gray-700 text-sm font-bold mb-2">Email del usuario:</label>
                        <input type="email" wire:model="user_email" id="user_email" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" required>
                        @error('user_email') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                    </div>

                    <div class="mb-4">
                        <label for="user_password" class="block text-gray-700 text-sm font-bold mb-2">Contraseña:</label>
                        <input type="password" wire:model="user_password" id="user_password" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" required>
                        @error('user_password') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                    </div>

                    <div class="mb-4">
                        <label for="user_password_confirmation" class="block text-gray-700 text-sm font-bold mb-2">Confirmar contraseña:</label>
                        <input type="password" wire:model="user_password_confirmation" id="user_password_confirmation" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" required>
                    </div>
                @else
                    <div class="mb-4 p-4 bg-gray-100 rounded-lg">
                        <p class="text-sm font-medium text-gray-700">Información de usuario</p>
                        <p class="text-sm text-gray-600 mt-1">Email: {{ $user_email }}</p>
                        
                        <div class="mt-3">
                            <button type="button" wire:click="$toggle('showPasswordFields')" class="text-sm text-blue-600 hover:text-blue-800">
                                {{ $showPasswordFields ? 'Cancelar' : 'Cambiar contraseña' }}
                            </button>
                            
                            @if($showPasswordFields)
                                <div class="mt-2 space-y-2">
                                    <div>
                                        <label for="user_password" class="block text-sm font-medium text-gray-700">Nueva contraseña:</label>
                                        <input type="password" wire:model="user_password" id="user_password" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                                        @error('user_password') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                                    </div>
                                    <div>
                                        <label for="user_password_confirmation" class="block text-sm font-medium text-gray-700">Confirmar nueva contraseña:</label>
                                        <input type="password" wire:model="user_password_confirmation" id="user_password_confirmation" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                @endif
                <div class="-mx-3 flex flex-wrap">
                    <div class="w-full px-3 sm:w-1/2">
                        <div class="mb-5">
                            <label for="codigo" class="mb-3 block text-base font-medium text-gray-700 dark:text-gray-300">
                                Código:
                            </label>
                            <input type="text" name="codigo" id="codigo" placeholder="Código de oficial"
                                wire:model="codigo"
                                class="w-full rounded-md border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 py-3 px-6 text-base font-medium text-gray-700 dark:text-gray-300 outline-none focus:border-[#6A64F1] focus:shadow-md" />
                            @error('codigo') <span class="text-red-500">{{ $message }}</span> @enderror
                        </div>
                    </div>
                    <div class="w-full px-3 sm:w-1/2">
                        <div class="mb-5">
                            <label for="dni" class="mb-3 block text-base font-medium text-gray-700 dark:text-gray-300">
                                DNI:
                            </label>
                            <input type="text" name="dni" id="dni" placeholder="DNI del oficial" wire:model="dni"
                                class="w-full rounded-md border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 py-3 px-6 text-base font-medium text-gray-700 dark:text-gray-300 outline-none focus:border-[#6A64F1] focus:shadow-md" />
                            @error('dni') <span class="text-red-500">{{ $message }}</span> @enderror
                        </div>
                    </div>
                </div>
                <div class="mb-5">
                    <label for="nombre" class="mb-3 block text-base font-medium text-gray-700 dark:text-gray-300">
                        Nombres:
                    </label>
                    <input type="text" name="nombre" id="nombre" placeholder="Nombres del oficial" wire:model="nombre"
                        class="w-full rounded-md border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 py-3 px-6 text-base font-medium text-gray-700 dark:text-gray-300 outline-none focus:border-[#6A64F1] focus:shadow-md" />
                    @error('nombre') <span class="text-red-500">{{ $message }}</span> @enderror
                </div>
                <div class="mb-5">
                    <label for="apellido" class="mb-3 block text-base font-medium text-gray-700 dark:text-gray-300">
                        Apellidos:
                    </label>
                    <input type="text" name="apellido" id="apellido" placeholder="Apellidos del oficial"
                        wire:model="apellido"
                        class="w-full rounded-md border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 py-3 px-6 text-base font-medium text-gray-700 dark:text-gray-300 outline-none focus:border-[#6A64F1] focus:shadow-md" />
                    @error('apellido') <span class="text-red-500">{{ $message }}</span> @enderror
                </div>
                <div class="-mx-3 flex flex-wrap">
                    <div class="w-full px-3 sm:w-1/2">
                        <div class="mb-5">
                            <label for="fecha_nacimiento" class="mb-3 block text-base font-medium text-gray-700 dark:text-gray-300">
                                Fecha Nacimiento:
                            </label>
                            <input type="date" name="fecha_nacimiento" id="fecha_nacimiento" wire:model="fecha_nacimiento"
                                class="w-full rounded-md border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 py-3 px-6 text-base font-medium text-gray-700 dark:text-gray-300 outline-none focus:border-[#6A64F1] focus:shadow-md" />
                            @error('fecha_nacimiento') <span class="text-red-500">{{ $message }}</span> @enderror
                        </div>
                    </div>
                    <div class="w-full px-3 sm:w-1/2">
                        <div class="mb-5">
                            <label class="block text-sm mb-4 font-medium text-gray-700 dark:text-gray-300">Sexo:</label>
                            <select
                                class="w-full rounded-md border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 py-3 px-6 text-base font-medium text-gray-700 dark:text-gray-300 outline-none focus:border-[#6A64F1] focus:shadow-md"
                                id="sexo" name="sexo" wire:model.live="sexo" required>
                                <option value="">Seleccione el sexo</option>
                                <option value="Femenino">Femenino</option>
                                <option value="Masculino">Masculino</option>
                            </select>
                            @error('sexo') <span class="text-red-500">{{ $message }}</span> @enderror
                        </div>
                    </div>
                    <div class="w-full px-3 sm:w-1/2">
                        <div class="mb-5">
                            <label for="telefono" class="mb-3 block text-sm font-medium text-gray-700 dark:text-gray-300">
                                Teléfono:
                            </label>
                            <input type="text" name="telefono" id="telefono" placeholder="Ingrese teléfono"
                                wire:model="telefono"
                                class="w-full rounded-md border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 py-3 px-6 text-base font-medium text-gray-700 dark:text-gray-300 outline-none focus:border-[#6A64F1] focus:shadow-md" />
                            @error('telefono') <span class="text-red-500">{{ $message }}</span> @enderror
                        </div>
                    </div>
                    <div class="w-full px-3 sm:w-1/2">
                        <div class="mb-5">
                            <label for="correo" class="mb-3 block text-base font-medium text-gray-700 dark:text-gray-300">
                                Correo electrónico:
                            </label>
                            <input type="email" name="correo" id="correo" placeholder="Ingrese correo" wire:model="correo"
                                class="w-full rounded-md border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 py-3 px-6 text-base font-medium text-gray-700 dark:text-gray-300 outline-none focus:border-[#6A64F1] focus:shadow-md" />
                            @error('correo') <span class="text-red-500">{{ $message }}</span> @enderror
                        </div>
                    </div>
                </div>

                <div class="mb-5">
                    <label for="residencia" class="mb-3 block text-base font-medium text-gray-700 dark:text-gray-300">
                        Residencia:
                    </label>
                    <textarea type="email" name="residencia" id="residencia" placeholder="Residencia del oficial"
                        wire:model="residencia"
                        class="w-full rounded-md border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 py-3 px-6 text-base font-medium text-gray-700 dark:text-gray-300 outline-none focus:border-[#6A64F1] focus:shadow-md"></textarea>
                    @error('residencia') <span class="text-red-500">{{ $message }}</span> @enderror
                </div>

                <div class="-mx-3 flex flex-wrap">
                    <div class="w-full px-3 sm:w-1/2">
                        <div class="mb-5">
                            <label for="estado_civil" class="mb-3 block text-base font-medium text-gray-700 dark:text-gray-300">
                                Estado Civil:
                            </label>
                            <select wire:model="estado_civil" id="estado_civil" name="estado_civil"
                                class="w-full rounded-md border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 py-3 px-6 text-base font-medium text-gray-700 dark:text-gray-300 outline-none focus:border-[#6A64F1] focus:shadow-md">
                                <option value="">Seleccione estado civil</option>
                                <option value="Soltero/a">Soltero/a</option>
                                <option value="Casado/a">Casado/a</option>
                                <option value="Divorciado/a">Divorciado/a</option>
                                <option value="Viudo/a">Viudo/a</option>
                                <option value="Unión Libre">Unión Libre</option>
                            </select>
                            @error('estado_civil') <span class="text-red-500">{{ $message }}</span> @enderror
                        </div>
                    </div>
                    <div class="w-full px-3 sm:w-1/2">
                        <div class="mb-5">
                            <label for="direccion" class="mb-3 block text-base font-medium text-gray-700 dark:text-gray-300">
                                Dirección:
                            </label>
                            <input type="text" name="direccion" id="direccion" placeholder="Dirección completa"
                                wire:model="direccion"
                                class="w-full rounded-md border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 py-3 px-6 text-base font-medium text-gray-700 dark:text-gray-300 outline-none focus:border-[#6A64F1] focus:shadow-md" />
                            @error('direccion') <span class="text-red-500">{{ $message }}</span> @enderror
                        </div>
                    </div>
                </div>

                <div class="-mx-3 flex flex-wrap">
                    <div class="w-full px-3 sm:w-1/2">
                        <div class="mb-5">
                            <label for="grado_academico_alto" class="mb-3 block text-base font-medium text-gray-700 dark:text-gray-300">
                                Grado Académico Más Alto:
                            </label>
                            <select wire:model="grado_academico_alto" id="grado_academico_alto" name="grado_academico_alto"
                                class="w-full rounded-md border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 py-3 px-6 text-base font-medium text-gray-700 dark:text-gray-300 outline-none focus:border-[#6A64F1] focus:shadow-md">
                                <option value="">Seleccione grado académico</option>
                                <option value="Bachiller">Bachiller</option>
                                <option value="Licenciatura">Licenciatura</option>
                                <option value="Especialidad">Especialidad</option>
                                <option value="Maestría">Maestría</option>
                                <option value="Doctorado">Doctorado</option>
                            </select>
                            @error('grado_academico_alto') <span class="text-red-500">{{ $message }}</span> @enderror
                        </div>
                    </div>
                    <div class="w-full px-3 sm:w-1/2">
                        <div class="mb-5">
                            <label for="pais_grado_academico" class="mb-3 block text-base font-medium text-gray-700 dark:text-gray-300">
                                País Donde Obtuvo el Grado:
                            </label>
                            <input type="text" name="pais_grado_academico" id="pais_grado_academico" placeholder="País donde obtuvo el grado"
                                wire:model="pais_grado_academico"
                                class="w-full rounded-md border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 py-3 px-6 text-base font-medium text-gray-700 dark:text-gray-300 outline-none focus:border-[#6A64F1] focus:shadow-md" />
                            @error('pais_grado_academico') <span class="text-red-500">{{ $message }}</span> @enderror
                        </div>
                    </div>
                </div>

                <div class="mb-5">
                    <label for="grados_imparte" class="mb-3 block text-base font-medium text-gray-700 dark:text-gray-300">
                        Grados Académicos a los que Imparte Clase:
                    </label>
                    <textarea name="grados_imparte" id="grados_imparte" placeholder="Ejemplo: Primaria, Secundaria, Bachillerato, Universidad"
                        wire:model="grados_imparte" rows="2"
                        class="w-full rounded-md border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 py-3 px-6 text-base font-medium text-gray-700 dark:text-gray-300 outline-none focus:border-[#6A64F1] focus:shadow-md"></textarea>
                    @error('grados_imparte') <span class="text-red-500">{{ $message }}</span> @enderror
                </div>

                <div class="-mx-3 flex flex-wrap">
                    <div class="w-full px-3 sm:w-1/2">
                        <div class="mb-5">
                            <label for="experiencia_nes" class="mb-3 block text-base font-medium text-gray-700 dark:text-gray-300">
                                Experiencia en NES (años):
                            </label>
                            <input type="number" name="experiencia_nes" id="experiencia_nes" placeholder="Años de experiencia"
                                wire:model="experiencia_nes" min="0" step="1"
                                class="w-full rounded-md border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 py-3 px-6 text-base font-medium text-gray-700 dark:text-gray-300 outline-none focus:border-[#6A64F1] focus:shadow-md" />
                            @error('experiencia_nes') <span class="text-red-500">{{ $message }}</span> @enderror
                        </div>
                    </div>
                    <div class="w-full px-3 sm:w-1/2">
                        <div class="mb-5">
                            <label for="numero_colegiacion" class="mb-3 block text-base font-medium text-gray-700 dark:text-gray-300">
                                Número de Colegiación:
                            </label>
                            <input type="text" name="numero_colegiacion" id="numero_colegiacion" placeholder="Número de colegiación profesional"
                                wire:model="numero_colegiacion"
                                class="w-full rounded-md border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 py-3 px-6 text-base font-medium text-gray-700 dark:text-gray-300 outline-none focus:border-[#6A64F1] focus:shadow-md" />
                            @error('numero_colegiacion') <span class="text-red-500">{{ $message }}</span> @enderror
                        </div>
                    </div>
                </div>

                <!-- Campos específicos de oficial -->
                <div class="-mx-3 flex flex-wrap">
                    <div class="w-full px-3 sm:w-1/2">
                        <div class="mb-5">
                            <label for="rango" class="mb-3 block text-base font-medium text-gray-700 dark:text-gray-300">
                                Rango:
                            </label>
                            <select wire:model="rango" id="rango" name="rango"
                                class="w-full rounded-md border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 py-3 px-6 text-base font-medium text-gray-700 dark:text-gray-300 outline-none focus:border-[#6A64F1] focus:shadow-md">
                                <option value="">Seleccionar rango...</option>
                                <option value="Teniente">Teniente</option>
                                <option value="Capitán">Capitán</option>
                                <option value="Mayor">Mayor</option>
                                <option value="Teniente Coronel">Teniente Coronel</option>
                                <option value="Coronel">Coronel</option>
                                <option value="General">General</option>
                            </select>
                            @error('rango') <span class="text-red-500">{{ $message }}</span> @enderror
                        </div>
                    </div>
                    <div class="w-full px-3 sm:w-1/2">
                        <div class="mb-5">
                            <label for="unidad_asignada" class="mb-3 block text-base font-medium text-gray-700 dark:text-gray-300">
                                Unidad Asignada:
                            </label>
                            <input type="text" name="unidad_asignada" id="unidad_asignada" placeholder="Unidad donde está asignado"
                                wire:model="unidad_asignada"
                                class="w-full rounded-md border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 py-3 px-6 text-base font-medium text-gray-700 dark:text-gray-300 outline-none focus:border-[#6A64F1] focus:shadow-md" />
                            @error('unidad_asignada') <span class="text-red-500">{{ $message }}</span> @enderror
                        </div>
                    </div>
                </div>

                <div class="-mx-3 flex flex-wrap">
                    <div class="w-full px-3 sm:w-1/2">
                        <div class="mb-5">
                            <label for="fecha_promocion" class="mb-3 block text-base font-medium text-gray-700 dark:text-gray-300">
                                Fecha de Promoción:
                            </label>
                            <input type="date" name="fecha_promocion" id="fecha_promocion" wire:model="fecha_promocion"
                                class="w-full rounded-md border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 py-3 px-6 text-base font-medium text-gray-700 dark:text-gray-300 outline-none focus:border-[#6A64F1] focus:shadow-md" />
                            @error('fecha_promocion') <span class="text-red-500">{{ $message }}</span> @enderror
                        </div>
                    </div>
                    <div class="w-full px-3 sm:w-1/2">
                        <div class="mb-5">
                            <label for="estado_servicio" class="mb-3 block text-base font-medium text-gray-700 dark:text-gray-300">
                                Estado de Servicio:
                            </label>
                            <select wire:model="estado_servicio" id="estado_servicio" name="estado_servicio"
                                class="w-full rounded-md border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 py-3 px-6 text-base font-medium text-gray-700 dark:text-gray-300 outline-none focus:border-[#6A64F1] focus:shadow-md">
                                <option value="Activo">Activo</option>
                                <option value="Licencia">Licencia</option>
                                <option value="Suspendido">Suspendido</option>
                                <option value="Retirado">Retirado</option>
                            </select>
                            @error('estado_servicio') <span class="text-red-500">{{ $message }}</span> @enderror
                        </div>
                    </div>
                </div>

                <div class="mb-5">
                    <label for="especialidad_policial" class="mb-3 block text-base font-medium text-gray-700 dark:text-gray-300">
                        Especialidad Policial:
                    </label>
                    <input type="text" name="especialidad_policial" id="especialidad_policial" placeholder="Especialidad dentro de la policía"
                        wire:model="especialidad_policial"
                        class="w-full rounded-md border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 py-3 px-6 text-base font-medium text-gray-700 dark:text-gray-300 outline-none focus:border-[#6A64F1] focus:shadow-md" />
                    @error('especialidad_policial') <span class="text-red-500">{{ $message }}</span> @enderror
                </div>

                <div class="mb-5">
                    <label for="condecoraciones" class="mb-3 block text-base font-medium text-gray-700 dark:text-gray-300">
                        Condecoraciones:
                    </label>
                    <textarea name="condecoraciones" id="condecoraciones" placeholder="Condecoraciones recibidas"
                        wire:model="condecoraciones" rows="3"
                        class="w-full rounded-md border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 py-3 px-6 text-base font-medium text-gray-700 dark:text-gray-300 outline-none focus:border-[#6A64F1] focus:shadow-md"></textarea>
                    @error('condecoraciones') <span class="text-red-500">{{ $message }}</span> @enderror
                </div>

                <div class="mb-5">
                    <div class="flex">
                        <label class="mb-3 block text-base font-medium text-gray-700 dark:text-gray-300"
                            for="hoja_vida">Hoja de Vida (PDF):</label>
                        @if ($hoja_vida instanceof \Illuminate\Http\UploadedFile)
                            <p class="ml-8 text-sm text-green-600">Archivo seleccionado: {{ $hoja_vida->getClientOriginalName() }}</p>
                        @endif
                    </div>
                    <input wire:model="hoja_vida"
                        class="block w-full text-lg text-gray-900 border border-gray-300 rounded-lg cursor-pointer bg-gray-50 dark:text-gray-400 focus:outline-none dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400"
                        aria-describedby="hoja_vida_help" id="hoja_vida" type="file" accept=".pdf">
                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-300" id="hoja_vida_help">Solo archivos PDF (MAX. 10MB).
                    </p>
                    @error('hoja_vida') <span class="text-red-500">{{ $message }}</span> @enderror
                </div>

                <div class="-mx-3 flex flex-wrap">
                    <div class="w-full px-3 sm:w-1/2">
                        <div class="mb-5">
                            <label for="facultad" class="mb-3 block text-base font-medium text-gray-700 dark:text-gray-300">
                                Facultad:
                            </label>
                            <input type="text" name="facultad" id="facultad" placeholder="Facultad o departamento"
                                wire:model="facultad"
                                class="w-full rounded-md border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 py-3 px-6 text-base font-medium text-gray-700 dark:text-gray-300 outline-none focus:border-[#6A64F1] focus:shadow-md" />
                            @error('facultad') <span class="text-red-500">{{ $message }}</span> @enderror
                        </div>
                    </div>
                    <div class="w-full px-3 sm:w-1/2">
                        <div class="mb-5">
                            <label for="banco" class="mb-3 block text-base font-medium text-gray-700 dark:text-gray-300">
                                Banco:
                            </label>
                            <input type="text" name="banco" id="banco" placeholder="Nombre del banco"
                                wire:model="banco"
                                class="w-full rounded-md border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 py-3 px-6 text-base font-medium text-gray-700 dark:text-gray-300 outline-none focus:border-[#6A64F1] focus:shadow-md" />
                            @error('banco') <span class="text-red-500">{{ $message }}</span> @enderror
                        </div>
                    </div>
                </div>

                <div class="mb-5">
                    <label for="cuenta_banco" class="mb-3 block text-base font-medium text-gray-700 dark:text-gray-300">
                        Cuenta de Banco:
                    </label>
                    <input type="text" name="cuenta_banco" id="cuenta_banco" placeholder="Número de cuenta bancaria"
                        wire:model="cuenta_banco"
                        class="w-full rounded-md border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 py-3 px-6 text-base font-medium text-gray-700 dark:text-gray-300 outline-none focus:border-[#6A64F1] focus:shadow-md" />
                    @error('cuenta_banco') <span class="text-red-500">{{ $message }}</span> @enderror
                </div>

                <div>
                    <x-button wire:click.prevent="store()" wire:loading.attr="disabled" wire:target="foto" type="button" class="w-full">
                        {{ $oficial_id ? 'Editar oficial' : 'Crear oficial' }}
                    </x-button>
                </div>
            </form>
        </div>
    </div>
</div>