  <nav class="p-3 space-y-1">
      <a href="#basic-info" @click="active = '#basic-info'"
          :class="active === '#basic-info' ? 'bg-blue-50 text-blue-600' : 'text-gray-700 hover:bg-gray-50'"
          class="flex items-center gap-3 px-4 py-3 rounded-xl font-medium transition group">
          <i class="fa-regular fa-id-card w-5"></i>
          <span>{{ __('teacher.profile.tabs.basic_info') }}</span>
      </a>

      <a href="#socials" @click="active = '#socials'"
          :class="active === '#socials' ? 'bg-blue-50 text-blue-600' : 'text-gray-700 hover:bg-gray-50'"
          class="flex items-center gap-3 px-4 py-3 rounded-xl font-medium transition group">
          <i class="fa-solid fa-share-nodes w-5"></i>
          <span>{{ __('teacher.profile.tabs.socials') }}</span>
      </a>

      <div class="border-t border-gray-100 my-2"></div>

      <a href="#password" @click="active = '#password'" :class="active === '#password' ? 'bg-red-50' : ''"
          class="flex items-center gap-3 px-4 py-3 text-red-600 hover:bg-red-50 rounded-xl font-medium transition">
          <i class="fa-solid fa-lock w-5"></i>
          <span>{{ __('teacher.profile.tabs.password') }}</span>
      </a>
  </nav>
