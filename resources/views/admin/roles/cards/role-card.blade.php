 @php
     $data = [
         'id' => $role->id,
         'name' => $role->name,
         'desc' => $role->desc,
         'permission_ids' => $role->permissions->pluck('id')->toArray(),
     ];
     $dataDelete = [
         'id' => $role->id,
         'name' => $role->name,
     ];
     $roleJsonData = json_encode($data);
     $roleJsonDataDelete = json_encode($dataDelete);
     $routeUpdate = route('admin.roles.update', $role->id);
     $routeDelete = route('admin.roles.destroy', $role->id);
 @endphp
 <div
     class="bg-white p-6 rounded-[2rem] shadow-sm border border-gray-100 hover:shadow-md transition group relative flex flex-col">

     <div class="flex justify-between items-start mb-3">
         <h3 class="text-xl font-black text-gray-900 leading-tight pr-4">
             {{ $role->name }}
         </h3>

         {{-- Các nút chức năng (Chỉ hiện khi hover) --}}
         @canany(['roles.restore', 'roles.force-delete', 'roles.show', 'roles.edit', 'roles.destroy'])
             <div class="flex gap-2 opacity-0 group-hover:opacity-100 transition shrink-0">
                 @if ($role->trashed())
                     {{-- 1. NÚT KHÔI PHỤC (Màu Xanh Ngọc) --}}
                     @can('roles.restore')
                         <button type="button"
                             @click="openConfirm({
                                action: '{{ route('admin.roles.restore', $role->id) }}',
                                method: 'POST',
                                type: 'success',
                                title: 'Khôi phục vai trò?',
                                message: 'Vai trò <b>{{ $role->name }}</b> sẽ được khôi phục và hoạt động trở lại.',
                                buttonText: 'Khôi phục ngay'
                            })"
                             class="w-8 h-8 rounded-full flex items-center justify-center bg-emerald-50 text-emerald-600 border border-emerald-100 hover:bg-emerald-100 hover:scale-110 transition shadow-sm"
                             title="Khôi phục vai trò này">
                             <i class="fa-solid fa-rotate-left"></i>
                         </button>
                     @endcan


                     {{-- 2. NÚT XÓA VĨNH VIỄN (Màu Đỏ - Cảnh báo cao) --}}
                     @can('roles.force-delete')
                         <button type="button"
                             @click="openConfirm({
                                action: '{{ route('admin.roles.force-delete', $role->id) }}', 
                                method: 'DELETE',
                                type: 'danger',
                                title: 'Xóa vĩnh viễn?',
                                message: 'CẢNH BÁO: Vai trò <b>{{ $role->name }}</b> sẽ bị xóa hoàn toàn khỏi cơ sở dữ liệu.<br>Hành động này <b class=\'text-red-600 uppercase\'>không thể hoàn tác</b>!',
                                buttonText: 'Xóa vĩnh viễn'
                            })"
                             class="w-8 h-8 rounded-full flex items-center justify-center bg-red-50 text-red-500 border border-red-100 hover:bg-red-100 hover:text-red-600 hover:scale-110 transition shadow-sm"
                             title="Xóa vĩnh viễn (Không thể khôi phục)">
                             <i class="fa-solid fa-eraser"></i>
                         </button>
                     @endcan
                 @else
                     @can('roles.show')
                         <button @click="openShowModal('{{ route('admin.roles.show', $role->id) }}')"
                             class="w-8 h-8 rounded-lg flex items-center justify-center bg-gray-50 text-gray-600 hover:bg-indigo-50 hover:text-indigo-600 transition"
                             title="Xem chi tiết">
                             <i class="fa-solid fa-eye text-sm"></i>
                         </button>
                     @endcan

                     @can('roles.edit')
                         <button
                             class="w-8 h-8 rounded-lg flex items-center justify-center bg-gray-50 text-gray-600 hover:bg-blue-50 hover:text-blue-600 transition"
                             @click="openModal('edit', '{{ $routeUpdate }}', {{ $roleJsonData }})">
                             <i class="fa-solid fa-pen text-sm"></i>
                         </button>
                     @endcan
                     @can('roles.destroy')
                         <button
                             @click="openConfirm({
                                action: `{{ $routeDelete }}`,
                                method: `DELETE`,
                                type: `danger`,
                                title: `Xóa vai trò?`,
                                message: `Bạn có chắc muốn xóa <b>{{ $role->name }}</b>? Hành động này không thể hoàn tác.`,
                                buttonText: `Xóa ngay`,
                                })"
                             class="w-8 h-8 rounded-lg flex items-center justify-center bg-gray-50 text-gray-600 hover:bg-red-50 hover:text-red-500 transition">
                             <i class="fa-solid fa-trash text-sm"></i>
                         </button>
                     @endcan
                 @endif

             </div>
         @endcanany
     </div>

     {{-- Mô tả --}}
     <p class="text-sm text-gray-500 mb-6 line-clamp-2 grow">
         {{ $role->desc }}
     </p>

     {{-- Danh sách quyền hạn --}}
     <div class="space-y-2 mb-6">
         @if (!empty($role->permissions))
             @foreach ($role->permissions->take(4) as $permission)
                 <div class="flex items-center gap-2 text-[11px] uppercase font-bold text-gray-600 tracking-wider">
                     <i class="fa-solid fa-check text-green-500/80"></i>
                     {{ $permission->name }}
                 </div>
             @endforeach
             @if ($role->permissions->count() > 4)
                 <div class="text-xs text-gray-400 italic pl-5">
                     + còn {{ $role->permissions->count() - 4 }} quyền khác
                 </div>
             @endif
         @else
             <span class="text-xs text-gray-400 italic">Chưa cấp quyền</span>
         @endif
     </div>

     {{-- Phần Footer (User avatar) --}}
     <div class="pt-4 border-t border-gray-50 flex items-center justify-between mt-auto">
         <div class="flex -space-x-2">
             @if (!empty($role->users))
                 @foreach ($role->users->take(4) as $item)
                     <img class="w-8 h-8 rounded-full border-2 border-white ring-1 ring-gray-50"
                         src="{{ $item->avatar_url }}" alt="">
                 @endforeach
             @endif
             @if ($role->users->count() > 4)
                 <span
                     class="w-8 h-8 rounded-full border-2 border-white bg-gray-50 ring-1 ring-gray-50 flex items-center justify-center text-[10px] font-bold text-gray-500">
                     + {{ $role->users->count() - 4 }}
                 </span>
             @endif

         </div>
         <span class="text-xs font-medium text-gray-500">{{ $role->users->count() }} thành viên</span>
     </div>
 </div>
