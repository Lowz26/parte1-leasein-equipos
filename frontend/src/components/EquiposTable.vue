<script setup>
import { ref, watch } from 'vue';
import DataTable from 'primevue/datatable';
import Column from 'primevue/column';
import InputText from 'primevue/inputtext';
import Tag from 'primevue/tag';
import Button from 'primevue/button';
import { FilterMatchMode } from '@primevue/core/api';

const props = defineProps({
  equipos: {
    type: Array,
    default: () => [],
  },
  totalBaseCount: {
    type: Number,
    default: 0,
  },
  loading: {
    type: Boolean,
    default: false,
  },
  resetSignal: {
    type: Number,
    default: 0,
  },
});

const emit = defineEmits(['limpiar-todo', 'update:visible-count']);

const createDefaultFilters = () => ({
  codigo: { value: null, matchMode: FilterMatchMode.CONTAINS },
  cliente: { value: null, matchMode: FilterMatchMode.CONTAINS },
  tipo: { value: null, matchMode: FilterMatchMode.CONTAINS },
  estado: { value: null, matchMode: FilterMatchMode.CONTAINS },
  fecha_entrega: { value: null, matchMode: FilterMatchMode.CONTAINS },
});

const filters = ref(createDefaultFilters());
const filteredCount = ref(props.equipos.length);

function computeFilteredLength(list) {
  return list.filter((row) =>
    Object.entries(filters.value).every(([field, entry]) => {
      const term = typeof entry?.value === 'string' ? entry.value.trim().toLowerCase() : '';
      if (!term) {
        return true;
      }
      return String(row?.[field] ?? '').toLowerCase().includes(term);
    })
  ).length;
}

watch(
  () => props.equipos,
  (list) => {
    const count = computeFilteredLength(list);
    filteredCount.value = count;
    emit('update:visible-count', count);
  },
  { immediate: true }
);

watch(
  () => props.resetSignal,
  () => {
    filters.value = createDefaultFilters();
    filteredCount.value = props.equipos.length;
    emit('update:visible-count', props.equipos.length);
  }
);

function clearColumnFilters() {
  filters.value = createDefaultFilters();
  filteredCount.value = props.equipos.length;
  emit('update:visible-count', props.equipos.length);
}

function onFilter(event) {
  const count = Array.isArray(event.filteredValue)
    ? event.filteredValue.length
    : props.equipos.length;
  filteredCount.value = count;
  emit('update:visible-count', count);
}

function estadoSeverity(estado) {
  switch (estado) {
    case 'Disponible':
      return 'success';
    case 'Alquilado':
      return 'info';
    case 'En Mantenimiento':
      return 'warn';
    case 'En Tránsito':
      return 'secondary';
    default:
      return 'contrast';
  }
}
</script>

<template>
  <section class="panel-card" aria-label="Listado de equipos tecnológicos">
    <div class="table-toolbar">
      <div>
        <h2 class="panel-title">
          <i class="pi pi-server" aria-hidden="true"></i>
          Inventario de equipos
        </h2>
        <p class="panel-desc">
          Mostrando {{ filteredCount }} de {{ totalBaseCount }} equipos registrados. Usa los filtros por subcadena en cada columna.
        </p>
      </div>

      <Button
        label="Limpiar filtros de columnas"
        icon="pi pi-eraser"
        size="small"
        severity="secondary"
        outlined
        type="button"
        @click="clearColumnFilters"
      />
    </div>

    <DataTable
      v-model:filters="filters"
      :value="equipos"
      :loading="loading"
      filterDisplay="row"
      paginator
      :rows="10"
      :rowsPerPageOptions="[10, 25, 50]"
      stripedRows
      removableSort
      responsiveLayout="scroll"
      dataKey="id"
      @filter="onFilter"
    >
      <Column
        field="codigo"
        header="Código"
        sortable
        :showFilterMenu="false"
        style="min-width: 10rem"
      >
        <template #body="{ data }">
          <span class="code-badge">{{ data.codigo }}</span>
        </template>
        <template #filter="{ filterModel, filterCallback }">
          <InputText
            v-model="filterModel.value"
            type="text"
            class="column-filter-input"
            placeholder="Ej: EQ"
            @input="filterCallback()"
          />
        </template>
      </Column>

      <Column
        field="cliente"
        header="Cliente"
        sortable
        :showFilterMenu="false"
        style="min-width: 14rem"
      >
        <template #filter="{ filterModel, filterCallback }">
          <InputText
            v-model="filterModel.value"
            type="text"
            class="column-filter-input"
            placeholder="Filtrar cliente"
            @input="filterCallback()"
          />
        </template>
      </Column>

      <Column
        field="tipo"
        header="Tipo"
        sortable
        :showFilterMenu="false"
        style="min-width: 11rem"
      >
        <template #filter="{ filterModel, filterCallback }">
          <InputText
            v-model="filterModel.value"
            type="text"
            class="column-filter-input"
            placeholder="Filtrar tipo"
            @input="filterCallback()"
          />
        </template>
      </Column>

      <Column
        field="estado"
        header="Estado"
        sortable
        :showFilterMenu="false"
        style="min-width: 11rem"
      >
        <template #body="{ data }">
          <Tag :value="data.estado" :severity="estadoSeverity(data.estado)" />
        </template>
        <template #filter="{ filterModel, filterCallback }">
          <InputText
            v-model="filterModel.value"
            type="text"
            class="column-filter-input"
            placeholder="Filtrar estado"
            @input="filterCallback()"
          />
        </template>
      </Column>

      <Column
        field="fecha_entrega"
        header="Fecha de Entrega"
        sortable
        :showFilterMenu="false"
        style="min-width: 11rem"
      >
        <template #filter="{ filterModel, filterCallback }">
          <InputText
            v-model="filterModel.value"
            type="text"
            class="column-filter-input"
            placeholder="Ej: 2026-03"
            @input="filterCallback()"
          />
        </template>
      </Column>

      <template #empty>
        <div class="empty-state">
          <i class="pi pi-inbox" aria-hidden="true"></i>
          <p style="margin: 0.25rem 0 0.75rem">
            No se encontraron equipos que coincidan con los filtros actuales.
          </p>
          <Button
            label="Restablecer filtros"
            icon="pi pi-refresh"
            size="small"
            outlined
            type="button"
            @click="emit('limpiar-todo')"
          />
        </div>
      </template>
    </DataTable>
  </section>
</template>
