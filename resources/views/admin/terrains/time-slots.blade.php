@extends('admin.layouts.admin')

@section('title', 'Gestion des créneaux - Admin')
@section('page-title', 'Gestion des créneaux horaires - ' . $terrain->name)

@section('content')
    <div style="margin-bottom: 20px;">
        <a href="{{ route('admin.terrains.index') }}" class="btn btn-secondary">← Retour aux terrains</a>
    </div>

    <div class="form-card">
        <h3 style="margin-bottom: 20px;">Configurer les créneaux horaires</h3>
        
        <form method="POST" action="{{ route('admin.terrains.time-slots.update', $terrain->id_terrain) }}">
            @csrf
            @method('PUT')

            <div id="time-slots-container">
                @php
                    $timeSlots = $terrain->timeSlots->isEmpty() 
                        ? [['start' => '08:00', 'end' => '10:00'],
                           ['start' => '10:00', 'end' => '12:00'],
                           ['start' => '12:00', 'end' => '14:00'],
                           ['start' => '14:00', 'end' => '16:00'],
                           ['start' => '16:00', 'end' => '18:00'],
                           ['start' => '18:00', 'end' => '20:00'],
                           ['start' => '20:00', 'end' => '22:00']]
                        : $terrain->timeSlots->map(function($slot) {
                            return [
                                'start' => substr($slot->start_time, 0, 5),
                                'end' => substr($slot->end_time, 0, 5)
                            ];
                        })->toArray();
                @endphp

                @foreach($timeSlots as $index => $slot)
                    <div class="time-slot-row" style="display: grid; grid-template-columns: 1fr 1fr auto; gap: 10px; margin-bottom: 10px;">
                        <div>
                            <label>Heure de début</label>
                            <input type="time" name="time_slots[{{ $index }}][start_time]" 
                                   class="form-control" value="{{ $slot['start'] ?? $slot['start_time'] }}" required>
                        </div>
                        <div>
                            <label>Heure de fin</label>
                            <input type="time" name="time_slots[{{ $index }}][end_time]" 
                                   class="form-control" value="{{ $slot['end'] ?? $slot['end_time'] }}" required>
                        </div>
                        <div style="display: flex; align-items: flex-end;">
                            <button type="button" class="btn btn-danger" onclick="this.closest('.time-slot-row').remove()">Supprimer</button>
                        </div>
                    </div>
                @endforeach
            </div>

            <div style="margin: 20px 0;">
                <button type="button" class="btn btn-secondary" onclick="addTimeSlot()">+ Ajouter un créneau</button>
            </div>

            <div class="form-group">
                <button type="submit" class="btn-submit">Enregistrer les créneaux</button>
            </div>
        </form>
    </div>

    <script>
        let slotCount = {{ count($timeSlots) }};
        
        function addTimeSlot() {
            const container = document.getElementById('time-slots-container');
            const html = `
                <div class="time-slot-row" style="display: grid; grid-template-columns: 1fr 1fr auto; gap: 10px; margin-bottom: 10px;">
                    <div>
                        <label>Heure de début</label>
                        <input type="time" name="time_slots[${slotCount}][start_time]" class="form-control" required>
                    </div>
                    <div>
                        <label>Heure de fin</label>
                        <input type="time" name="time_slots[${slotCount}][end_time]" class="form-control" required>
                    </div>
                    <div style="display: flex; align-items: flex-end;">
                        <button type="button" class="btn btn-danger" onclick="this.closest('.time-slot-row').remove()">Supprimer</button>
                    </div>
                </div>
            `;
            container.insertAdjacentHTML('beforeend', html);
            slotCount++;
        }
    </script>
@endsection