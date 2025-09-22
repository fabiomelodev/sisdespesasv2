<?php

namespace App\Filament\Widgets;

use App\Helpers\FormatCurrency;
use Filament\Actions\BulkActionGroup;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;
use Illuminate\Database\Eloquent\Builder;
use App\Models\ImmediateExpense;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Tables\Columns\TextColumn;
use Filament\Widgets\Concerns\InteractsWithPageFilters;

class ImmediateExpensesFixedPedingWidget extends TableWidget
{
    use InteractsWithPageFilters;

    protected int | string | array $columnSpan = [
        'default' => 'full',
        'lg'      => 3
    ];
    public function table(Table $table): Table
    {
        $startDate = $this->pageFilters['startDate'] ?? null;

        $endDate = $this->pageFilters['endDate'] ?? null;

        $query = ImmediateExpense::query()
            ->where('type', 'fixo')
            ->where('status', 'pendente')
            ->when($startDate, fn($query) => $query->whereDate('due_date', '>=', $startDate))
            ->when($endDate, fn($query) => $query->whereDate('due_date', '<=', $endDate))
            ->orderBy('due_date', 'desc');

        $valueTotal = FormatCurrency::getFormatCurrency($query->sum('value'));

        return $table
            ->query(fn(): Builder => $query)
            ->heading('Pendentes')
            ->description('Total: ' . ($valueTotal))
            ->paginated(false)
            ->columns([
                TextColumn::make('title')
                    ->label('Título'),
                TextColumn::make('category.title')
                    ->label('Categoria'),
                TextColumn::make('due_date')
                    ->label('Vencimento')
                    ->dateTime('d/m/y'),
                TextColumn::make('value')
                    ->label('Valor')
                    ->formatStateUsing(fn($state) => FormatCurrency::getFormatCurrency($state))
            ])
            ->filters([
                //
            ])
            ->headerActions([
                //
            ])
            ->recordActions([
                EditAction::make()
                    ->schema([
                        TextInput::make('title')
                            ->label('Título')
                            ->required(),
                        Select::make('bank_id')
                            ->relationship('bank', 'title')
                            ->label('Banco')
                            ->required(),
                        DatePicker::make('due_date')
                            ->label('Vencimento')
                            ->displayFormat('d/m/y')
                            ->required(),
                        DatePicker::make('pay_day')
                            ->label('Data de pagamento')
                            ->displayFormat('d/m/y')
                            ->required(),
                        TextInput::make('value')
                            ->label('Valor')
                            ->required(),
                        Select::make('status')
                            ->label('Status')
                            ->options([
                                'pendente' => 'Pendente',
                                'pago'     => 'Pago',
                            ])
                            ->required()
                            ->columnSpan('full')
                    ]),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    //
                ]),
            ]);
    }
}
