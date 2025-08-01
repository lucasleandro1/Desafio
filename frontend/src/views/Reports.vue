<template>
  <div class="reports">
    <div class="bg-white shadow rounded-lg">
      <div class="px-4 py-5 sm:p-6">
        <h1 class="text-3xl font-bold text-gray-900 mb-6">Relatórios</h1>
        
        <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
          <!-- Gráfico de departamentos -->
          <div class="bg-gray-50 p-6 rounded-lg">
            <h3 class="text-lg font-medium text-gray-900 mb-4">Departamentos</h3>
            <div class="space-y-3">
              <div class="flex items-center justify-between">
                <span class="text-sm text-gray-600">Recursos Humanos</span>
                <span class="text-sm font-medium text-gray-900">12 itens</span>
              </div>
              <div class="w-full bg-gray-200 rounded-full h-2">
                <div class="bg-blue-600 h-2 rounded-full" style="width: 75%"></div>
              </div>
            </div>
            
            <div class="space-y-3 mt-4">
              <div class="flex items-center justify-between">
                <span class="text-sm text-gray-600">Tecnologia</span>
                <span class="text-sm font-medium text-gray-900">8 itens</span>
              </div>
              <div class="w-full bg-gray-200 rounded-full h-2">
                <div class="bg-green-600 h-2 rounded-full" style="width: 50%"></div>
              </div>
            </div>
            
            <div class="space-y-3 mt-4">
              <div class="flex items-center justify-between">
                <span class="text-sm text-gray-600">Financeiro</span>
                <span class="text-sm font-medium text-gray-900">6 itens</span>
              </div>
              <div class="w-full bg-gray-200 rounded-full h-2">
                <div class="bg-yellow-600 h-2 rounded-full" style="width: 37%"></div>
              </div>
            </div>
          </div>

          <!-- Status dos itens -->
          <div class="bg-gray-50 p-6 rounded-lg">
            <h3 class="text-lg font-medium text-gray-900 mb-4">Status dos Itens</h3>
            <div class="space-y-4">
              <div class="flex items-center">
                <div class="w-4 h-4 bg-green-500 rounded-full mr-3"></div>
                <span class="text-sm text-gray-600 flex-1">Ativos</span>
                <span class="text-sm font-medium text-gray-900">18</span>
              </div>
              <div class="flex items-center">
                <div class="w-4 h-4 bg-yellow-500 rounded-full mr-3"></div>
                <span class="text-sm text-gray-600 flex-1">Pendentes</span>
                <span class="text-sm font-medium text-gray-900">5</span>
              </div>
              <div class="flex items-center">
                <div class="w-4 h-4 bg-red-500 rounded-full mr-3"></div>
                <span class="text-sm text-gray-600 flex-1">Inativos</span>
                <span class="text-sm font-medium text-gray-900">2</span>
              </div>
            </div>
          </div>
        </div>

        <!-- Tabela de resumo -->
        <div class="mt-8">
          <h3 class="text-lg font-medium text-gray-900 mb-4">Resumo Mensal</h3>
          <div class="overflow-hidden shadow ring-1 ring-black ring-opacity-5 md:rounded-lg">
            <table class="min-w-full divide-y divide-gray-300">
              <thead class="bg-gray-50">
                <tr>
                  <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Mês</th>
                  <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Novos Itens</th>
                  <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Concluídos</th>
                  <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Taxa de Conclusão</th>
                </tr>
              </thead>
              <tbody class="bg-white divide-y divide-gray-200">
                <tr v-for="month in monthlyData" :key="month.month">
                  <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{{ month.month }}</td>
                  <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ month.newItems }}</td>
                  <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ month.completed }}</td>
                  <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                    <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full" :class="getCompletionRateClass(month.completionRate)">
                      {{ month.completionRate }}%
                    </span>
                  </td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import { ref } from 'vue'

export default {
  name: 'Reports',
  setup() {
    const monthlyData = ref([
      { month: 'Janeiro', newItems: 15, completed: 12, completionRate: 80 },
      { month: 'Fevereiro', newItems: 18, completed: 16, completionRate: 89 },
      { month: 'Março', newItems: 22, completed: 18, completionRate: 82 },
      { month: 'Abril', newItems: 19, completed: 15, completionRate: 79 },
      { month: 'Maio', newItems: 25, completed: 22, completionRate: 88 }
    ])

    const getCompletionRateClass = (rate) => {
      if (rate >= 90) return 'bg-green-100 text-green-800'
      if (rate >= 80) return 'bg-yellow-100 text-yellow-800'
      return 'bg-red-100 text-red-800'
    }

    return {
      monthlyData,
      getCompletionRateClass
    }
  }
}
</script>
