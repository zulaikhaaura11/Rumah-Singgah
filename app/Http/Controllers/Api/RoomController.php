<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\RoomResource;
use App\Jobs\CheckLowVacancyJob;
use App\Models\Room;
use App\Services\RoomOccupancyService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class RoomController extends Controller
{
    /**
     * Display a paginated listing of rooms with optional search and filters.
     */
    public function index(Request $request): JsonResponse
    {
        $rooms = Room::query()
            ->with(['roomType', 'activeTenant'])
            ->when($request->filled('search'), function ($q) use ($request): void {
                $term = '%'.trim((string) $request->string('search')).'%';
                $q->where(fn ($sub) => $sub->where('room_number', 'like', $term)->orWhere('name', 'like', $term));
            })
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->string('status')))
            ->when($request->filled('room_type_id'), fn ($q) => $q->where('room_type_id', $request->integer('room_type_id')))
            ->orderBy('room_number')
            ->paginate($request->integer('per_page', 15));

        return response()->json([
            'status' => 'success',
            'data' => RoomResource::collection($rooms->items()),
            'meta' => [
                'current_page' => $rooms->currentPage(),
                'last_page' => $rooms->lastPage(),
                'per_page' => $rooms->perPage(),
                'total' => $rooms->total(),
            ],
        ]);
    }

    /**
     * Display a single room resource.
     */
    public function show(Room $room): JsonResponse
    {
        $room->load(['roomType', 'activeTenant']);

        return response()->json([
            'status' => 'success',
            'data' => new RoomResource($room),
        ]);
    }

    /**
     * Store a newly created room in storage.
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $this->validateRoom($request);

        $room = Room::query()->create($validated);
        $room->load(['roomType', 'activeTenant']);

        CheckLowVacancyJob::dispatch();

        return response()->json([
            'status' => 'success',
            'message' => 'Kamar berhasil ditambahkan.',
            'data' => new RoomResource($room),
        ], 201);
    }

    /**
     * Update the specified room in storage.
     */
    public function update(Request $request, Room $room): JsonResponse
    {
        $validated = $this->validateRoom($request, $room->id);

        $room->update($validated);
        $room->load(['roomType', 'activeTenant']);

        CheckLowVacancyJob::dispatch();

        return response()->json([
            'status' => 'success',
            'message' => 'Perubahan tersimpan.',
            'data' => new RoomResource($room),
        ]);
    }

    /**
     * Soft-delete the specified room and detach any active tenant.
     */
    public function destroy(Room $room, RoomOccupancyService $occupancyService): JsonResponse
    {
        $occupancyService->softDeleteRoom($room);

        CheckLowVacancyJob::dispatch();

        return response()->json([
            'status' => 'success',
            'message' => 'Kamar berhasil diarsipkan.',
        ]);
    }

    /**
     * Shared validation rules for room creation and updates.
     *
     * @return array<string, mixed>
     */
    private function validateRoom(Request $request, ?int $ignoreId = null): array
    {
        return $request->validate([
            'room_number' => ['required', 'string', 'max:20', Rule::unique('rooms', 'room_number')->ignore($ignoreId)],
            'name' => ['required', 'string', 'min:3', 'max:120'],
            'room_type_id' => ['required', 'integer', 'exists:room_types,id'],
            'floor' => ['required', 'integer', 'min:1', 'max:20'],
            'price' => ['required', 'integer', 'min:100000', 'max:50000000'],
            'facilities' => ['required', 'string', 'min:3', 'max:500'],
            'description' => ['nullable', 'string', 'max:1000'],
            'status' => ['sometimes', 'required', Rule::in([
                Room::STATUS_AVAILABLE,
                Room::STATUS_OCCUPIED,
                Room::STATUS_MAINTENANCE,
            ])],
        ], [
            'room_number.required' => 'Nomor kamar wajib diisi.',
            'room_number.unique' => 'Nomor kamar ini sudah digunakan.',
            'name.required' => 'Nama kamar wajib diisi.',
            'room_type_id.required' => 'Tipe kamar wajib dipilih.',
            'room_type_id.exists' => 'Tipe kamar tidak ditemukan.',
            'floor.required' => 'Lantai wajib diisi.',
            'price.required' => 'Harga sewa wajib diisi.',
            'facilities.required' => 'Fasilitas kamar wajib diisi.',
        ]);
    }
}
