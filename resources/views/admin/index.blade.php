<x-app-layout>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
        <h1 class="text-base text-gray-900 mb-2">Административная панель</h1>

        <div class="overflow-x-auto">
            <table class="w-full table-fixed text-left text-sm text-gray-900">
                <thead>
                    <tr>
                        <th class="w-1/4 font-normal pb-2 pr-6">ФИО</th>
                        <th class="w-1/4 font-normal pb-2 pr-6">Текст заявления</th>
                        <th class="w-1/4 font-normal pb-2 pr-6">Номер автомобиля</th>
                        
                        <th class="w-1/4 font-normal pb-2">Статус</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($reports as $report)
                        <tr>
                            <td class="align-top pb-3 pr-6">
                                {{ $report->user?->fullName() ?? 'Не указан' }}
                            </td>
                            <td class="align-top pb-3 pr-6 break-words">
                                {{ $report->description }}
                            </td>
                            <td class="align-top pb-3 pr-6">
                                {{ $report->number }}
                            </td>
                            <td class="align-top pb-3">
                                <div>
                            <form class="status-form" action="{{route('reports.status.update', $report->id)}}" method="POST">
                                @method('patch')
                                @csrf
                                <select name="status_id" id="status_id">
                                    @foreach($statuses as $status)
                                    <option value="{{$status->id}}" {{$status->id === $report->status_id ? 'selected' : ''}}>
                                        {{$status->name}}
                                    </option>
                                    @endforeach
                                </select>
                            </form>
                        </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="py-4 text-gray-500">
                                Заявок пока нет.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>
