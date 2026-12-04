let name = "labonno"
console.log("Name is " + name)
console.log(`Her Name is ${name}`)

const skills = ["Javascript, react, next js, nest js"]
const project = {
  title:"Crickverse",
  stars:10
}

console.log(project.title)

skills.forEach((skill)=> console.log(skill))

class User {
  constructor(name){
    this.name = name;
  }
}

const user = new User("Rakib")
console.log(user.name)

if(project.stars === 10){
  console.log("Outstanding")
}else if (project.stars <= 7 && project.stars >= 9){
  console.log("Good")
}else if (project.stars >= 4 && project.stars >= 6){
  console.log("Poor")
}
