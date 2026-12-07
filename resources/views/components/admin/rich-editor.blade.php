@props([
    'name' => 'content',
    'label' => 'Konten',
    'value' => '',
])

<div
    x-data="{
        html: @js((string) $value),
        sourceMode: false,
        exec(cmd, val = null) {
            this.$refs.editor.focus();
            document.execCommand(cmd, false, val);
            this.sync();
        },
        link() {
            const url = prompt('Masukkan URL tautan:', 'https://');
            if (url) {
                this.exec('createLink', url);
            }
        },
        sync() {
            this.html = this.$refs.editor.innerHTML;
        },
        toggleMode() {
            this.sourceMode = !this.sourceMode;
            if (!this.sourceMode) {
                this.$nextTick(() => {
                    this.$refs.editor.innerHTML = this.html;
                });
            }
        }
    }"
    x-init="$refs.editor.innerHTML = html"
    class="space-y-1.5"
>
    <div class="flex items-center justify-between">
        <label class="block text-sm font-semibold text-text-main">{{ $label }}</label>
        <button type="button" @click="toggleMode()" class="text-xs font-semibold text-navy hover:underline cursor-pointer">
            <span x-text="sourceMode ? 'Mode Visual' : 'Mode HTML'"></span>
        </button>
    </div>

    <div class="rounded-xl border border-border-soft bg-white overflow-hidden">
        <div x-show="!sourceMode" class="flex flex-wrap items-center gap-1 px-2.5 py-2 bg-surface border-b border-border-soft text-xs font-semibold text-text-main">
            <button type="button" @click="exec('formatBlock', 'p')" class="px-2 py-1 rounded hover:bg-white cursor-pointer" title="Paragraf">P</button>
            <button type="button" @click="exec('formatBlock', 'h2')" class="px-2 py-1 rounded hover:bg-white cursor-pointer" title="Heading 2">H2</button>
            <button type="button" @click="exec('formatBlock', 'h3')" class="px-2 py-1 rounded hover:bg-white cursor-pointer" title="Heading 3">H3</button>
            <span class="h-4 w-px bg-border-soft mx-1"></span>
            <button type="button" @click="exec('bold')" class="px-2 py-1 rounded hover:bg-white font-bold cursor-pointer" title="Tebal">B</button>
            <button type="button" @click="exec('italic')" class="px-2 py-1 rounded hover:bg-white italic cursor-pointer" title="Miring">I</button>
            <button type="button" @click="exec('underline')" class="px-2 py-1 rounded hover:bg-white underline cursor-pointer" title="Garis Bawah">U</button>
            <span class="h-4 w-px bg-border-soft mx-1"></span>
            <button type="button" @click="exec('insertUnorderedList')" class="px-2 py-1 rounded hover:bg-white cursor-pointer" title="Daftar Poin">&bull; List</button>
            <button type="button" @click="exec('insertOrderedList')" class="px-2 py-1 rounded hover:bg-white cursor-pointer" title="Daftar Angka">1. List</button>
            <button type="button" @click="link()" class="px-2 py-1 rounded hover:bg-white cursor-pointer" title="Sisipkan Tautan">Link</button>
        </div>

        <div
            x-show="!sourceMode"
            x-ref="editor"
            contenteditable="true"
            @input="sync()"
            class="prose max-w-none min-h-[260px] p-4 text-sm text-text-main focus:outline-none"
        ></div>

        <textarea
            x-show="sourceMode"
            x-cloak
            x-model="html"
            rows="12"
            class="w-full p-4 font-mono text-xs text-text-main focus:outline-none"
        ></textarea>

        <input type="hidden" name="{{ $name }}" :value="html">
    </div>
</div>
