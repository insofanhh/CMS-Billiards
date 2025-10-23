<?php

namespace App\Filament\Resources\Orders;

use App\Filament\Resources\Orders\Pages\CreateOrder;
use App\Filament\Resources\Orders\Pages\EditOrder;
use App\Filament\Resources\Orders\Pages\ListOrders;
use App\Filament\Resources\Orders\Schemas\OrderForm;
use App\Filament\Resources\Orders\Tables\OrdersTable;
use App\Models\Order;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Forms\Form;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Grid;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class OrderResource extends Resource
{
    protected static ?string $model = Order::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'order_code';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make('Thông tin đơn hàng')
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                Select::make('table_id')
                                    ->label('Chọn bàn')
                                    ->options(function () {
                                        return \App\Models\TablesBilliard::all()
                                            ->mapWithKeys(function ($table) {
                                                return [$table->id => $table->name . ' (' . $table->code . ')'];
                                            });
                                    })
                                    ->required()
                                    ->searchable(),
                                
                                Select::make('user_id')
                                    ->label('Khách hàng')
                                    ->relationship('user', 'name')
                                    ->required()
                                    ->searchable()
                                    ->preload(),
                            ]),
                        
                        Select::make('price_rate_id')
                            ->label('Bảng giá/giờ')
                            ->options(function () {
                                return \App\Models\PriceRate::with('tableType')
                                    ->where('active', true)
                                    ->get()
                                    ->mapWithKeys(function ($priceRate) {
                                        $label = $priceRate->tableType->name . ' - ' . number_format($priceRate->price_per_hour, 0, ',', '.') . ' VND/giờ';
                                        return [$priceRate->id => $label];
                                    });
                            })
                            ->required()
                            ->searchable(),
                        
                        Select::make('services')
                            ->label('Dịch vụ bổ sung')
                            ->relationship('services', 'name')
                            ->multiple()
                            ->searchable()
                            ->preload(),
                        
                        Textarea::make('notes')
                            ->label('Ghi chú')
                            ->rows(3),
                    ]),
                
                Section::make('Quản lý thời gian chơi')
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                DateTimePicker::make('start_at')
                                    ->label('Thời gian bắt đầu')
                                    ->seconds(false),
                                
                                DateTimePicker::make('end_at')
                                    ->label('Thời gian kết thúc')
                                    ->seconds(false),
                            ]),
                        
                        Grid::make(3)
                            ->schema([
                                Select::make('status')
                                    ->label('Trạng thái')
                                    ->options([
                                        'pending' => 'Chờ xử lý',
                                        'confirmed' => 'Đã xác nhận',
                                        'in_progress' => 'Đang chơi',
                                        'completed' => 'Hoàn thành',
                                        'cancelled' => 'Đã hủy',
                                    ])
                                    ->required()
                                    ->default('pending'),
                                
                                TextInput::make('total_play_time_minutes')
                                    ->label('Tổng thời gian (phút)')
                                    ->numeric()
                                    ->disabled(),
                                
                                TextInput::make('total_paid')
                                    ->label('Tổng tiền (VND)')
                                    ->numeric()
                                    ->disabled(),
                            ]),
                    ])
                    ->collapsible(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return OrdersTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListOrders::route('/'),
            'create' => CreateOrder::route('/create'),
            'edit' => EditOrder::route('/{record}/edit'),
        ];
    }
}
