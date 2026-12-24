add_executable(al560_cycle_checkpoint main.cpp)
target_compile_options(al560_cycle_checkpoint PRIVATE
    $<$<CXX_COMPILER_ID:GNU,Clang>:-Wall;-Wextra;-Wpedantic;-Werror>
)
add_test(NAME al560_cycle_checkpoint COMMAND al560_cycle_checkpoint)
