<template>
  <div class="department-list">
    <div class="bg-white shadow rounded-lg">
      <div class="px-4 py-5 sm:p-6">
        <div class="flex justify-between items-center mb-6">
          <h1 class="text-3xl font-bold text-gray-900">Departamentos</h1>
          <router-link
            to="/departments/create"
            class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500"
          >
            <svg class="mr-2 -ml-1 w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
            </svg>
            Novo Departamento
          </router-link>
        </div>

        <!-- Lista de departamentos -->
        <div class="overflow-hidden shadow ring-1 ring-black ring-opacity-5 md:rounded-lg">
          <table class="min-w-full divide-y divide-gray-300">
            <thead class="bg-gray-50">
              <tr>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nome</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Descrição</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Itens</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                <th class="relative px-6 py-3"><span class="sr-only">Ações</span></th>
              </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
              <tr v-for="department in departments" :key="department.id">
                <td class="px-6 py-4 whitespace-nowrap">
                  <div class="text-sm font-medium text-gray-900">{{ department.name }}</div>
                </td>
                <td class="px-6 py-4">
                  <div class="text-sm text-gray-500">{{ department.description }}</div>
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                  {{ department.itemCount }}
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                  <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full" :class="getStatusClass(department.status)">
                    {{ department.status }}
                  </span>
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                  <router-link :to="`/departments/${department.id}`" class="text-indigo-600 hover:text-indigo-900 mr-4">
                    Ver
                  </router-link>
                  <router-link :to="`/departments/${department.id}/edit`" class="text-indigo-600 hover:text-indigo-900">
                    Editar
                  </router-link>
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import { ref, onMounted } from 'vue'

export default {
  name: 'DepartmentList',
  setup() {
    const departments = ref([])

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
      departments.value = [
        {
          id: 1,
          name: 'Recursos Humanos',
          description: 'Gestão de pessoas e processos relacionados',
          itemCount: 12,
          status: 'Ativo'
        },
        {
          id: 2,
          name: 'Tecnologia',
          description: 'Desenvolvimento e manutenção de sistemas',
          itemCount: 8,
          status: 'Ativo'
        },
        {
          id: 3,
          name: 'Financeiro',
          description: 'Controle financeiro e contabilidade',
          itemCount: 6,
          status: 'Ativo'
        }
      ]
    })

    return {
      departments,
      getStatusClass
    }
  }
}
</script>
