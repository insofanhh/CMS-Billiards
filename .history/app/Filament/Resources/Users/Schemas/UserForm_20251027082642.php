<?php

namespace App\Filament\Resources\Users\Schemas;

use Filament\Schemas\Schema;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\CheckboxList;
use Filament\Forms\Components\Select;

class UserForm
{
    public static function configure(Schema $schema): Schema
    {
        return static::configureForCreate($schema);
    }

    public static function configureForEdit(Schema $schema): Schema
    {
        return static::configureForEdit($schema);
    }

    public static function configureForCreate(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->label('Tên')
                    ->required()
                    ->maxLength(255),
                
                TextInput::make('email')
                    ->label('Email')
                    ->email()
                    ->unique(ignoreRecord: true)
                    ->required()
                    ->maxLength(255),
                
                TextInput::make('phone')
                    ->label('Số điện thoại')
                    ->maxLength(50),
                
                TextInput::make('password')
                    ->label('Mật khẩu')
                    ->password()
                    ->required()
                    ->confirmed()
                    ->minLength(8)
                    ->maxLength(255),
                
                TextInput::make('password_confirmation')
                    ->label('Xác nhận mật khẩu')
                    ->password()
                    ->required()
                    ->minLength(8)
                    ->maxLength(255),
                
                CheckboxList::make('roles')
                    ->label('Vai trò')
                    ->relationship('roles', 'name')
                    ->searchable()
                    ->preload()
                    ->required()
                    ->helperText('Chọn ít nhất một vai trò cho người dùng'),
            ]);
    }

    public static function configureForEdit(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->label('Tên')
                    ->required()
                    ->maxLength(255),
                
                TextInput::make('email')
                    ->label('Email')
                    ->email()
                    ->unique(ignoreRecord: true)
                    ->required()
                    ->maxLength(255),
                
                TextInput::make('phone')
                    ->label('Số điện thoại')
                    ->maxLength(50),
                
                TextInput::make('password')
                    ->label('Mật khẩu mới')
                    ->password()
                    ->confirmed()
                    ->minLength(8)
                    ->maxLength(255)
                    ->helperText('Để trống nếu không muốn đổi mật khẩu'),
                
                TextInput::make('password_confirmation')
                    ->label('Xác nhận mật khẩu mới')
                    ->password()
                    ->minLength(8)
                    ->maxLength(255),
                
                CheckboxList::make('roles')
                    ->label('Vai trò')
                    ->relationship('roles', 'name')
                    ->searchable()
                    ->preload()
                    ->required(),
            ]);
    }
}
