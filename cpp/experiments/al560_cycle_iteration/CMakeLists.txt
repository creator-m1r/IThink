add_executable(al560_cycle_iteration main.cpp)
target_compile_options(al560_cycle_iteration PRIVATE
    $<$<CXX_COMPILER_ID:GNU,Clang>:-Wall;-Wextra;-Wpedantic;-Werror>
)
add_test(NAME al560_cycle_iteration COMMAND al560_cycle_iteration)
