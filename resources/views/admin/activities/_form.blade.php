<!-- Form Inputs -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-6">
    <div class="md:col-span-1 space-y-4">
        <div>
            <label for="title" class="block text-sm font-medium leading-6 text-gray-900">Judul
                Aktivitas</label>
            <div class="mt-2">
                <input type="text" name="title" id="title" required
                    value="{{ old('title', $activity->title ?? '') }}"
                    class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6"
                    placeholder="Contoh: Membuat Kucing Berjalan">
            </div>
        </div>
        <div>
            <label for="instruction" class="block text-sm font-medium leading-6 text-gray-900">Instruksi/Petunjuk
                Soal</label>
            <div class="mt-2">
                <textarea name="instruction" id="instruction" rows="5" required
                    class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6"
                    placeholder="Jelaskan apa yang harus dilakukan siswa di sini...">{{ old('instruction', $activity->instruction ?? '') }}</textarea>
            </div>
        </div>
        <!-- Hidden input untuk menyimpan kunci jawaban dari Blockly -->
        <input type="hidden" name="kunci_jawaban" id="kunci_jawaban">
    </div>

    <!-- Blockly Editor -->
    <div class="md:col-span-2">
        <p class="block text-sm font-medium leading-6 text-gray-900 mb-2">Editor Kunci Jawaban (Blockly)
        </p>
        <div id="blockly-editor" style="height: 480px; width: 100%; border: 1px solid #ccc; border-radius: 8px;">
        </div>
    </div>
</div>

<!-- XML untuk Toolbox Blockly -->
<xml id="toolbox" style="display: none">
    <category name="Logika" colour="%{BKY_LOGIC_HUE}">
        <block type="controls_if"></block>
        <block type="logic_compare"></block>
        <block type="logic_operation"></block>
        <block type="logic_negate"></block>
        <block type="logic_boolean"></block>
    </category>
    <category name="Ulang" colour="%{BKY_LOOPS_HUE}">
        <block type="controls_repeat_ext">
            <value name="TIMES">
                <shadow type="math_number">
                    <field name="NUM">10</field>
                </shadow>
            </value>
        </block>
        <block type="controls_whileUntil"></block>
    </category>
    <category name="Matematika" colour="%{BKY_MATH_HUE}">
        <block type="math_number"></block>
        <block type="math_arithmetic"></block>
    </category>
    <category name="Teks" colour="%{BKY_TEXTS_HUE}">
        <block type="text"></block>
        <block type="text_print"></block>
        <block type="text_prompt_ext"></block>
    </category>
    <category name="Variabel" colour="%{BKY_VARIABLES_HUE}" custom="VARIABLE"></category>
</xml>

@push('scripts')
    {{-- Memuat Blockly dari CDN --}}
    <script src="https://unpkg.com/blockly/blockly.min.js"></script>
    <script src="https://unpkg.com/blockly/msg/id.js"></script>
    <script>
        // Mengatur bahasa Blockly ke Bahasa Indonesia
        Blockly.setLocale(Blockly.Msg);

        document.addEventListener('DOMContentLoaded', function() {
            // Injeksi Blockly ke dalam div 'blockly-editor'
            const workspace = Blockly.inject('blockly-editor', {
                toolbox: document.getElementById('toolbox'),
                scrollbars: true,
                trashcan: true,
            });

            // Jika sedang mengedit, muat data XML yang sudah ada
            const existingXml = @json($activity->kunci_jawaban ?? null);
            if (existingXml) {
                try {
                    const xml = Blockly.Xml.textToDom(existingXml);
                    Blockly.Xml.domToWorkspace(xml, workspace);
                } catch (e) {
                    console.error("Gagal memuat XML Blockly:", e);
                }
            }

            // Setiap kali form disubmit, update hidden input dengan kode dari Blockly
            const form = document.getElementById('activity-form');
            const hiddenInput = document.getElementById('kunci_jawaban');
            form.addEventListener('submit', function(e) {
                const xml = Blockly.Xml.workspaceToDom(workspace);
                const xmlText = Blockly.Xml.domToText(xml);
                hiddenInput.value = xmlText;
            });
        });
    </script>
@endpush

