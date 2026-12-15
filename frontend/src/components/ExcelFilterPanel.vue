<script setup>
import { computed } from 'vue';
import Textarea from 'primevue/textarea';
import Button from 'primevue/button';
import Message from 'primevue/message';
import Tag from 'primevue/tag';
import { parseCodigosInput } from '../utils/codigosParser';

const props = defineProps({
  modelValue: {
    type: String,
    default: '',
  },
  loading: {
    type: Boolean,
    default: false,
  },
  validationResult: {
    type: Object,
    default: null,
  },
  apiError: {
    type: String,
    default: '',
  },
  hasActiveFilter: {
    type: Boolean,
    default: false,
  },
});

const emit = defineEmits(['update:modelValue', 'filtrar', 'limpiar', 'pegar-ejemplo']);

const parsedCodigos = computed(() => parseCodigosInput(props.modelValue));
</script>

<template>
  <section class="panel-card" aria-label="Filtrado por códigos pegados desde Excel">
    <div class="panel-header">
      <div>
        <h2 class="panel-title">
          <i class="pi pi-file-excel" aria-hidden="true"></i>
          Validación y filtro masivo desde Excel
        </h2>
        <p class="panel-desc">
          Pega códigos de equipos (uno por línea). Se filtrará la tabla por subcadena y se verificará en PostgreSQL cuáles existen.
        </p>
      </div>
      <Tag
        v-if="hasActiveFilter"
        value="Filtro por códigos activo"
        severity="info"
        icon="pi pi-filter"
      />
    </div>

    <div class="excel-grid">
      <div class="textarea-wrap">
        <label for="codigos-excel" class="sr-only">Códigos de equipos</label>
        <Textarea
          id="codigos-excel"
          :modelValue="modelValue"
          @update:modelValue="emit('update:modelValue', $event)"
          rows="5"
          autoResize
          fluid
          placeholder="Pega aquí tus códigos desde Excel (uno por línea), por ejemplo:&#10;EQ001&#10;EQ-A&#10;EQ999"
        />

        <div class="textarea-meta">
          <span>
            {{ parsedCodigos.length }} código{{ parsedCodigos.length === 1 ? '' : 's' }} único{{ parsedCodigos.length === 1 ? '' : 's' }} detectado{{ parsedCodigos.length === 1 ? '' : 's' }}
          </span>
          <span>Coincidencia por subcadena (sin distinguir mayúsculas)</span>
        </div>

        <div class="actions-row">
          <Button
            label="Filtrar por códigos pegados"
            icon="pi pi-search"
            :loading="loading"
            :disabled="parsedCodigos.length === 0"
            @click="emit('filtrar')"
          />
          <Button
            label="Pegar ejemplo de prueba"
            icon="pi pi-copy"
            severity="secondary"
            outlined
            type="button"
            @click="emit('pegar-ejemplo')"
          />
          <Button
            label="Limpiar filtros"
            icon="pi pi-filter-slash"
            severity="contrast"
            text
            type="button"
            @click="emit('limpiar')"
          />
        </div>
      </div>

      <div class="validation-box">
        <Message v-if="apiError" severity="error" :closable="false">
          {{ apiError }}
        </Message>

        <template v-else-if="validationResult">
          <Message
            v-if="validationResult.no_encontrados.length > 0"
            severity="warn"
            :closable="false"
          >
            <div>
              <strong>
                {{ validationResult.no_encontrados.length }} código{{ validationResult.no_encontrados.length === 1 ? '' : 's' }} no encontrado{{ validationResult.no_encontrados.length === 1 ? '' : 's' }} en la base de datos:
              </strong>
              <div class="chips-group">
                <Tag
                  v-for="codigo in validationResult.no_encontrados"
                  :key="`missing-${codigo}`"
                  :value="codigo"
                  severity="danger"
                  icon="pi pi-times-circle"
                />
              </div>
            </div>
          </Message>

          <Message
            v-if="validationResult.encontrados.length > 0 && validationResult.no_encontrados.length === 0"
            severity="success"
            :closable="false"
          >
            <div>
              <strong>Todos los códigos pegados existen en la base de datos ({{ validationResult.encontrados.length }}).</strong>
              <div class="chips-group">
                <Tag
                  v-for="codigo in validationResult.encontrados"
                  :key="`ok-${codigo}`"
                  :value="codigo"
                  severity="success"
                  icon="pi pi-check-circle"
                />
              </div>
            </div>
          </Message>

          <Message
            v-else-if="validationResult.encontrados.length > 0"
            severity="info"
            :closable="false"
          >
            <div>
              <strong>
                {{ validationResult.encontrados.length }} código{{ validationResult.encontrados.length === 1 ? '' : 's' }} encontrado{{ validationResult.encontrados.length === 1 ? '' : 's' }}:
              </strong>
              <div class="chips-group">
                <Tag
                  v-for="codigo in validationResult.encontrados"
                  :key="`found-${codigo}`"
                  :value="codigo"
                  severity="success"
                  icon="pi pi-check-circle"
                />
              </div>
            </div>
          </Message>
        </template>

        <div v-else class="validation-placeholder">
          <strong>Resultado de validación API</strong>
          <p style="margin: 0.35rem 0 0">
            Al presionar <em>"Filtrar por códigos pegados"</em>, se consultará <code>POST /api/validar-equipos</code> y aquí verás el detalle de códigos encontrados y no encontrados.
          </p>
        </div>
      </div>
    </div>
  </section>
</template>

<style scoped>
.sr-only {
  position: absolute;
  width: 1px;
  height: 1px;
  padding: 0;
  margin: -1px;
  overflow: hidden;
  clip: rect(0, 0, 0, 0);
  white-space: nowrap;
  border: 0;
}
</style>
