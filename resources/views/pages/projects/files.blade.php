<div class="container mx-auto py-8">
    <div class="flex items-center justify-between mb-6">
        <h2 class="text-xl font-semibold">Files</h2>
    </div>

    <!-- Dropzone -->
    <div
        x-data="{
            isDragging: false,
            files: [],

            init() {
                // Load existing files on page load
                fetch('{{ route('projects.files.index', $project->id) }}')
                    .then(res => res.json())
                    .then(data => {
                        this.files = data.files.map(f => ({
                            file: null,           // already uploaded, no File object
                            name: f.name,
                            preview: f.is_image ? f.url : null, // optional preview for images
                            uploadedUrl: f.url,
                            uploading: false
                        }));
                    })
                    .catch(err => console.error('Error fetching files:', err));
            },

            async handleDrop(e) {
                this.isDragging = false;
                const droppedFiles = Array.from(e.dataTransfer.files);
                await this.handleFiles(droppedFiles);
            },

            async handleFiles(selectedFiles) {
                const validTypes = ['image/png', 'image/jpeg', 'image/webp', 'image/svg+xml', 'application/pdf'];
                const validFiles = selectedFiles
                    .filter(file => validTypes.includes(file.type))
                    .map(file => ({
                        file,
                        name: file.name,
                        preview: URL.createObjectURL(file),
                        uploadedUrl: null,
                        uploading: true
                    }));

                if (!validFiles.length) return;

                this.files.push(...validFiles);
                await this.uploadFiles(validFiles);
            },

            async uploadFiles(localFiles) {
                if (!localFiles || !localFiles.length) return;

                const formData = new FormData();
                localFiles.forEach(f => formData.append('files[]', f.file));

                try {
                    const response = await fetch('{{ route('projects.files.store', $project->id) }}', {
                        method: 'POST',
                        headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                        body: formData
                    });

                    if (!response.ok) throw new Error('Upload failed');

                    const data = await response.json();

                    data.files?.forEach((uploaded, i) => {
                        const index = this.files.findIndex(f => f.name === localFiles[i].name);
                        if (index !== -1) {
                            this.files[index] = {
                                ...this.files[index],
                                uploadedUrl: uploaded.url,
                                uploading: false
                            };
                        }
                    });

                } catch (error) {
                    console.error('Upload error:', error);
                    localFiles.forEach(f => f.uploading = false);
                }
            },

            removeFile(index) {
                const fileToRemove = this.files[index];

                if (fileToRemove.uploadedUrl) {
                    fetch(fileToRemove.uploadedUrl, {
                        method: 'DELETE',
                        headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' }
                    }).catch(error => console.error('Delete error:', error));
                }

                this.files.splice(index, 1);
                if (fileToRemove.preview) URL.revokeObjectURL(fileToRemove.preview);
            }
        }"
        x-init="init()"
        class="transition border border-dashed rounded-xl cursor-pointer border-gray-300 hover:border-brand-500 dark:border-gray-700 dark:hover:border-brand-500"
    >

        <!-- Drop area -->
        <div
            @drop.prevent="handleDrop($event)"
            @dragover.prevent="isDragging = true"
            @dragleave.prevent="isDragging = false"
            @click="$refs.fileInput.click()"
            :class="isDragging
                ? 'border-brand-500 bg-gray-100 dark:bg-gray-800'
                : 'bg-gray-50 dark:bg-gray-900'"
            class="rounded-xl border-dashed border p-7 lg:p-10 transition"
        >
            <input
                x-ref="fileInput"
                type="file"
                multiple
                accept="image/png,image/jpeg,image/webp,image/svg+xml,application/pdf"
                class="hidden"
                @change="handleFiles([...$event.target.files]); $event.target.value=''"
            />

            <div class="flex flex-col items-center text-center">
                <h4 class="mb-3 font-semibold text-gray-800 dark:text-white">
                    <span x-show="!isDragging">Drag & Drop Files Here</span>
                    <span x-show="isDragging" x-cloak>Drop Files Here</span>
                </h4>
                <p class="text-sm text-gray-600 dark:text-gray-400 mb-3">
                    PNG, JPG, WebP, SVG, PDF up to 10MB
                </p>
                <span class="underline text-brand-500">Browse Files</span>
            </div>
        </div>

        <!-- Preview list -->
        <div x-show="files.length" x-cloak class="mt-4 p-4 border-t dark:border-gray-700">
            <ul class="space-y-3">
                <template x-for="(file, index) in files" :key="index">
                    <li class="flex items-center justify-between bg-gray-50 dark:bg-gray-800 p-3 rounded-lg">
                        <div class="flex items-center gap-3">
                            <img
                                :src="file.uploadedUrl ?? file.preview"
                                class="w-12 h-12 object-cover rounded"
                                x-show="file.preview || file.uploadedUrl"
                            >

                            <div>
                                <p class="text-sm text-gray-700 dark:text-gray-300" x-text="file.name"></p>

                                <span x-show="file.uploading" class="text-xs text-yellow-500">Uploading...</span>

                                <a x-show="file.uploadedUrl" :href="file.uploadedUrl" target="_blank" class="text-xs text-blue-500 underline block">
                                    View
                                </a>
                            </div>
                        </div>

                        <button @click.stop="removeFile(index)" class="text-red-500 hover:text-red-700">
                            ✕
                        </button>
                    </li>
                </template>
            </ul>
        </div>
    </div>
</div>