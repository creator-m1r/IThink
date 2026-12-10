#include <algorithm>
#include <cstdint>
#include <iostream>
#include <string>
#include <vector>

// Состояние жизненного цикла системы.
enum class RuyntimeStatus
{
    Initializing,
    Ready,
    Stopped
};

// Входной сигнал информации.
struct InputSignal
{
    std::uint64_t id;
    std::string source;
    std::string content;
};

//Общий результат регистрации.
enum class RegistrationError
{
    None,
    InvalidIdentity,
    RuntimeNotReady,
    InvalidId,
    EmptySource,
    EmptyContent,
    DuplicateId
};

//Результат выполнения операции.
struct RegistrationResult
{
    bool succeess;
    RegistrationError error;
};

//Единое состояние iThink.
struct CognitiveState
{
    std::string identity;
    RuntimeStatus status;

    std::vector<InputSignal> input;
};

// Регистрация входящего сигнала.
RegistrationResult registerInput(
    CognitiveState& state,
    const InputSignal& signal)
    {
        if (state.identity.empty())
        {
            return {false, RegistrationError::InvalidIdentity};
        }

        if (state.status != RuntimeStatus::Ready)
        {
            return {false, RegistrationError::RuntimeNotReady};
        }

        if (signal.id == 0)
        {
            return {false, RegistrationError::InvalidId};
        }

        if (signal.source.empty())
        {
            return {false, RegistrationError::EmptySource};
        }

        if 
    }


// Преобразование причины отказа в текст.

// Создаём единую систему.

// Формируем входящую информацию.

// Передаём информацию системе.

// Анализируем результат операции.
