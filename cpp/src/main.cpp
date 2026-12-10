#include <algorithm>
#include <cstdint>
#include <iostream>
#include <string>
#include <vector>

// Состояние жизненного цикла системы.
enum class RuntimeStatus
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
    bool success;
    RegistrationError error;
};

//Единое состояние iThink.
struct CognitiveState
{
    std::string identity;
    RuntimeStatus status;

    std::vector<InputSignal> inputs;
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

        if (signal.content.empty())
        {
            return {false, RegistrationError::EmptyContent};
        }

        const auto existing = std::find_if(
            state.inputs.begin(),
            state.inputs.end(),
            [&signal](const InputSignal& input)
            {
                return input.id == signal.id;
            }
        );

        if (existing != state.inputs.end())
        {
            return {false, RegistrationError::DuplicateId};
        }

        state.inputs.push_back(signal);

        return {true, RegistrationError::None};
    }


// Преобразование причины отказа в текст.
std::string getErrorDescription(RegistrationError error)
{
    switch (error)
    {
        case RegistrationError::None:
            return "No error";

        case RegistrationError::InvalidIdentity:
            return "Invalid system identity";

        case RegistrationError::RuntimeNotReady:
            return "Runtime is not ready";

        case RegistrationError::InvalidId:
            return "Invalid signal ID";

        case RegistrationError::EmptySource:
            return "Signal source is empty";

        case RegistrationError::EmptyContent:
            return "Signal content is empty";

        case RegistrationError::DuplicateId:
            return "Duplicate signal ID";
    }

    return "Unknown error";

}

int main()
{
// Создаём единую систему.
CognitiveState mind;

mind.identity = "IThink-001";
mind.status = RuntimeStatus::Ready;

// Формируем входящую информацию.
InputSignal signal;

signal.id = 1;
signal.source = "User";
signal.content = "Hello, IThink!";

// Передаём информацию системе.
const RegistrationResult result = registerInput(mind, signal);

// Анализируем результат операции.

    if (result.success)
{
        std::cout << "Registration successful!\n";

        std::cout << "System: " << mind.identity << '\n';

        std::cout << "Registered signals: " << mind.inputs.size() << '\n';

        std::cout << "Source: " << mind.inputs.back().source << '\n';

        std::cout << "Connect: " << mind.inputs.back().content << '\n';
}
    else
{
        std::cout << "Registration failed!\n";

        std::cout << "Reason: " << getErrorDescription(result.error) << '\n';
}

return 0;

}