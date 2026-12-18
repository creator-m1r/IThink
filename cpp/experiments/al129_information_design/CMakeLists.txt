add_executable(al129_information_design main.cpp)
target_compile_options(al129_information_design PRIVATE
    $<$<CXX_COMPILER_ID:GNU,Clang>:-Wall;-Wextra;-Wpedantic;-Wconversion;-Wsign-conversion>
)

add_test(NAME al129_information_design COMMAND al129_information_design)
