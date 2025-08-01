<template>
  <div class="department-show">
    <div class="bg-white shadow rounded-lg">
      <div class="px-4 py-5 sm:p-6">
        <div class="flex justify-between items-center mb-6">
          <h1 class="text-3xl font-bold text-gray-900">{{ department.name }}</h1>
          <div class="space-x-3">
            <router-link
              :to="`/departments/${department.id}/edit`"
              class="inline-flex items-center px-4 py-2 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500"
            >
              Editar
            </router-link>
            <router-link
              to="/departments"
              class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500"
            >
              Voltar
            </router-link>
          </div>
        </div>

        <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
          <!-- Informações do departamento -->
          <div class="lg:col-span-2">
            <div class="bg-gray-50 p-6 rounded-lg">
              <h3 class="text-lg font-medium text-gray-900 mb-4">Informações</h3>
              <dl class="space-y-4">
                <div>
                  <dt class="text-sm font-medium text-gray-500">Descrição</dt>
                  <dd class="mt-1 text-sm text-gray-900">{{ department.description }}</dd>
                </div>
                <div>
                  <dt class="text-sm font-medium text-gray-500">Status</dt>
                  <dd class="mt-1">
                    <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full" :class="getStatusClass(department.status)">
                      {{ department.status }}
                    </span>
                  </dd>
                </div>
                <div>
                  <dt class="text-sm font-medium text-gray-500">Total de Itens</dt>
                  <dd class="mt-1 text-sm text-gray-900">{{ department.itemCount }}</dd>
                </div>
              </dl>
            </div>
          </div>

          <!-- Estatísticas -->
          <div>
            <div class="bg-gray-50 p-6 rounded-lg">
              <h3 class="text-lg font-medium text-gray-900 mb-4">Estatísticas</h3>
              <div class="space-y-4">
                <div class="text-center">
                  <div class="text-2xl font-bold text-indigo-600">{{ department.itemCount }}</div>
                  <div class="text-sm text-gray-500">Total de Itens</div>
                </div>
                <div class="text-center">
                  <div class="text-2xl font-bold text-green-600">85%</div>
                  <div class="text-sm text-gray-500">Taxa de Conclusão</div>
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
import { useRoute } from 'vue-router'

export default {
  name: 'DepartmentShow',
  props: {
    id: {
      type: String,
      required: true
    }
  },
  setup(props) {
    const route = useRoute()
    const department = ref({})

    const getStatusClass = (status) => {
      switch (status) {
        case 'Ativo':
          return 'bg-green-100 text-green-800'
        case 'Inativo':
          return 'bg-red-100 text-red-800'
        default:
          return 'bg-gray-100 text-gray-800'
      }
    }

    onMounted(() => {
      // Mock data - substituir por chamada de API
      department.value = {
        id: props.id,
        name: 'Recursos Humanos',
        description: 'Departamento responsável pela gestão de pessoas e processos relacionados aos recursos humanos da empresa',
        status: 'Ativo',
        itemCount: 12
      }
    })

    return {
      department,
      getStatusClass
    }
  }
}
</script>
