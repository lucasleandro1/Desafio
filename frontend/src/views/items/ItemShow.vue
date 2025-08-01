<template>
  <div class="item-show">
    <div class="bg-white shadow rounded-lg">
      <div class="px-4 py-5 sm:p-6">
        <div class="flex justify-between items-center mb-6">
          <h1 class="text-3xl font-bold text-gray-900">{{ item.name }}</h1>
          <div class="space-x-3">
            <router-link
              :to="`/items/${item.id}/edit`"
              class="inline-flex items-center px-4 py-2 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500"
            >
              Editar
            </router-link>
            <router-link
              to="/items"
              class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500"
            >
              Voltar
            </router-link>
          </div>
        </div>

        <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
          <!-- Informações do item -->
          <div class="lg:col-span-2">
            <div class="bg-gray-50 p-6 rounded-lg">
              <h3 class="text-lg font-medium text-gray-900 mb-4">Informações</h3>
              <dl class="space-y-4">
                <div>
                  <dt class="text-sm font-medium text-gray-500">Descrição</dt>
                  <dd class="mt-1 text-sm text-gray-900">{{ item.description }}</dd>
                </div>
                <div>
                  <dt class="text-sm font-medium text-gray-500">Departamento</dt>
                  <dd class="mt-1 text-sm text-gray-900">{{ item.department }}</dd>
                </div>
                <div>
                  <dt class="text-sm font-medium text-gray-500">Tipo</dt>
                  <dd class="mt-1 text-sm text-gray-900">{{ item.type }}</dd>
                </div>
                <div>
                  <dt class="text-sm font-medium text-gray-500">Status</dt>
                  <dd class="mt-1">
                    <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full" :class="getStatusClass(item.status)">
                      {{ item.status }}
                    </span>
                  </dd>
                </div>
              </dl>
            </div>
          </div>

          <!-- Detalhes adicionais -->
          <div>
            <div class="bg-gray-50 p-6 rounded-lg">
              <h3 class="text-lg font-medium text-gray-900 mb-4">Detalhes</h3>
              <div class="space-y-4">
                <div class="text-center">
                  <div class="text-sm text-gray-500">Criado em</div>
                  <div class="text-sm font-medium text-gray-900">{{ formatDate(item.created_at) }}</div>
                </div>
                <div class="text-center">
                  <div class="text-sm text-gray-500">Última atualização</div>
                  <div class="text-sm font-medium text-gray-900">{{ formatDate(item.updated_at) }}</div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import { ref, onMounted } from 'vue'

export default {
  name: 'ItemShow',
  props: {
    id: {
      type: String,
      required: true
    }
  },
  setup(props) {
    const item = ref({})

    const getStatusClass = (status) => {
      switch (status) {
        case 'Ativo':
          return 'bg-green-100 text-green-800'
        case 'Pendente':
          return 'bg-yellow-100 text-yellow-800'
        case 'Inativo':
          return 'bg-red-100 text-red-800'
        default:
          return 'bg-gray-100 text-gray-800'
      }
    }

    const formatDate = (date) => {
      return new Date(date).toLocaleDateString('pt-BR')
    }

    onMounted(() => {
      // Mock data - substituir por chamada de API
      item.value = {
        id: props.id,
        name: 'Computador Dell',
        description: 'Notebook Dell Inspiron 15 com processador Intel i7, 16GB RAM, SSD 512GB',
        department: 'Tecnologia',
        type: 'Hardware',
        status: 'Ativo',
        created_at: '2024-01-15',
        updated_at: '2024-02-01'
      }
    })

    return {
      item,
      getStatusClass,
      formatDate
    }
  }
}
</script>
